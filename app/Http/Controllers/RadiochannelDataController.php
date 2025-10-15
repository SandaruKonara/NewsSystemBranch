<?php

namespace App\Http\Controllers;

use App\Models\Radiochannel;
use App\Models\Radiochanneldata;
use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;


class RadiochannelDataController extends Controller
{
    // Show video upload form
    public function create()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $radiochannels = Radiochannel::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('radiochannel.upload', compact('categories', 'classifications', 'keywords', 'radiochannels'));
    }

    // Handle the video upload
    public function rstore(Request $request)
    {
        // Validate the form inputs
        $validatedData = $request->validate([
            'audio' => 'nullable|mimes:mp3,wav,aac,ogg,flac,wma|max:20480', // Allow multiple audio formats, max 20MB
            'url' => 'nullable|url', // Validate URL
            'radiochannel_id' => 'required|string',
            'headline' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|string',
            'auther' => 'string',
            'date' => 'date',
            'keyword_ids' => 'nullable|array',
            'keyword_ids.*' => 'exists:keywords,id',
            'classification_id' => 'required|string',
        ]);

        // Handle audio upload
        if ($request->hasFile('audio')) {
            $audioFileName = time() . '_' . $request->file('audio')->getClientOriginalName();
            $audioPath = $request->file('audio')->storeAs('images', $audioFileName, 'public');
            $validatedData['audio'] = '/storage/' . $audioPath;
        } else {
            $validatedData['audio'] = null; // If no file is uploaded, store as NULL
        }

        // Handle keywords: multiple allowed but keep compatibility
        if (!empty($validatedData['keyword_ids']) && is_array($validatedData['keyword_ids'])) {
            $selectedKeywords = Keyword::whereIn('id', $validatedData['keyword_ids'])->get();
            $keywordNames = $selectedKeywords->pluck('name')->toArray();
            $validatedData['keyword'] = implode(', ', $keywordNames);
            $validatedData['keyword_id'] = (int) ($validatedData['keyword_ids'][0] ?? null);
            unset($validatedData['keyword_ids']);
        }

        // Store the news entry in the database
        Radiochanneldata::create($validatedData);

        // Redirect to the show page after storing the news entry
        return redirect()->route('radiochannel.upload')->with('flash_message', 'Video Data Saved Successfully');
    }

    public function rshow()
    {
        // Retrieve all news entries from the database
        $radiochannels= Radiochannel::all();
        $audio = Radiochanneldata::with(['radiochannel','category','classification','primaryKeyword'])->get(); // Fetch data with relations
        $categories = Category::all();
        $classifications = Classification::all();
        // Build keyword options from master table + distinct entered keywords
        $keywords = Keyword::orderBy('name')->pluck('name')->toArray();
        $entered = Radiochanneldata::whereNotNull('keyword')->where('keyword', '!=', '')->pluck('keyword')->toArray();
        $splitEntered = [];
        foreach ($entered as $kwStr) {
            foreach (explode(',', $kwStr) as $piece) {
                $trimmed = trim($piece);
                if ($trimmed !== '') { $splitEntered[] = $trimmed; }
            }
        }
        $keywordOptions = collect(array_unique(array_merge($keywords, $splitEntered)))->sort()->values();
        // Pass the data to the view
        return view('radiochannel.show', [
            'radiochannels' => $radiochannels,
            'categories' => $categories,
            'audio' => $audio,
            'classifications' => $classifications,
            'keywords' => $keywordOptions,
        ]);
    }
public function filter(Request $request)
{
    $categories = Category::all();
    $radiochannels = Radiochannel::all();
    $classifications = Classification::all();
    // Build keyword options from master table + distinct entered keywords
    $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
    $kwEntered = Radiochanneldata::whereNotNull('keyword')->where('keyword', '!=', '')->pluck('keyword')->toArray();
    $splitEntered = [];
    foreach ($kwEntered as $kwStr) {
        foreach (explode(',', $kwStr) as $piece) {
            $trimmed = trim($piece);
            if ($trimmed !== '') { $splitEntered[] = $trimmed; }
        }
    }
    $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

    $query = Radiochanneldata::with(['category', 'radiochannel', 'classification','primaryKeyword']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('radiochannel')) {
        $query->whereIn('radiochannel_id', $request->radiochannel);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    if ($request->filled('auther')) {
        $query->where('auther', 'LIKE', '%' . $request->auther . '%');
    }

    if ($request->filled('keyword_id')) {
        $query->where('keyword_id', $request->keyword_id);
    }

    // Keywords: support multi-select 'keywords[]' or single 'keyword'
    $selectedKeywords = array_filter((array) $request->input('keywords', []), fn($v) => trim((string)$v) !== '');
    if (empty($selectedKeywords) && $request->filled('keyword')) {
        $selectedKeywords = [$request->keyword];
    }
    if (!empty($selectedKeywords)) {
        $query->where(function($q) use ($selectedKeywords) {
            foreach ($selectedKeywords as $kw) {
                $kw = trim((string)$kw);
                if ($kw === '') { continue; }
                $q->orWhere('keyword', 'LIKE', '%' . $kw . '%')
                  ->orWhereHas('primaryKeyword', function($qq) use ($kw) {
                      $qq->where('name', 'LIKE', '%' . $kw . '%');
                  });
            }
        });
    }
     if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('date', [$request->date_from, $request->date_to]);
    }

    $audio = $query->paginate(10);

    return view('radiochannel.show', [
        'audio' => $audio,
        'categories' => $categories,
        'radiochannels' => $radiochannels,
        'classifications' => $classifications,
        'keywords' => $keywords,
    ]);
}


public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // ✅ Correct redirect route
    return redirect()->route('radiochannel.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = Radiochanneldata::with(['radiochannel','category','classification','primaryKeyword'])->whereIn('id', $cart)->get();

    return view('radiochannel.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('radiochannel.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('radiochannel.cart.view')->with('success', 'Selected news removed from cart.');
}

public function printSelected(Request $request)
{
    $selectedIds = $request->input('selected_news');

    if (!$selectedIds || count($selectedIds) === 0) {
        return back()->with('error', 'No news items selected for printing.');
    }

    $newsItems = Radiochanneldata::with(['radiochannel', 'category', 'classification','primaryKeyword'])
                    ->whereIn('id', $selectedIds)
                    ->get();

    return view('radiochannel.print', compact('newsItems'));
}
    

    
}