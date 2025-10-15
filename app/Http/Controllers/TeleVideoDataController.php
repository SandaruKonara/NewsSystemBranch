<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeleVideo;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Telechannel;

class TeleVideoDataController extends Controller
{
    // Show video upload form
    public function create()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $telechannels = Telechannel::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('telechannels.videos.vupload', compact('categories', 'classifications', 'keywords', 'telechannels'));
       
    }

    // Handle the video upload
    public function vstore(Request $request)
{
    // Validate the form inputs
    $validatedData = $request->validate([
        'video' => 'nullable|mimes:mp4,avi,mkv,mov,flv,wmv|max:1048576', // Allow multiple video formats, max 50MB
        'url' => 'nullable|url', // Validate URL
        'youtube_channel' => 'nullable|string|max:255',
        'telechannel_id' => 'required|string',
        'headline' => 'required|string|max:255',
        'content' => 'required|string',
        'category_id' => 'required|string',
        'classification_id' => 'required|string',
        'date' => 'date',
        'keyword_ids' => 'nullable|array',
        'keyword_ids.*' => 'exists:keywords,id',
        'author' => 'string'
    ]);

    // Handle video upload
    if ($request->hasFile('video')) {
        $videoFileName = time() . '_' . $request->file('video')->getClientOriginalName();
        $videoPath = $request->file('video')->storeAs('images', $videoFileName, 'public');
        $validatedData['video'] = '/storage/' . $videoPath;
    } else {
        $validatedData['video'] = null; // If no file is uploaded, store as NULL
    }

    // Store the URL
    $validatedData['url'] = $request->input('url');

    // Handle keywords: multiple allowed but keep compatibility
    if (!empty($validatedData['keyword_ids']) && is_array($validatedData['keyword_ids'])) {
        $selectedKeywords = Keyword::whereIn('id', $validatedData['keyword_ids'])->get();
        $keywordNames = $selectedKeywords->pluck('name')->toArray();
        $validatedData['keyword'] = implode(', ', $keywordNames);
        $validatedData['keyword_id'] = (int) ($validatedData['keyword_ids'][0] ?? null);
        unset($validatedData['keyword_ids']);
    }

    // Store the data in the database
    TeleVideo::create($validatedData);

    // Redirect with success message
    return redirect()->route('telechannels.videos.vupload')->with('flash_message', 'Video Data Saved Successfully');
}


    public function vshow()
    {
        // Retrieve all news entries from the database with relations
        $news = TeleVideo::with(['telechannel','category','classification','keyword'])->get();
        $telechannels = Telechannel::all();
        $categories = Category::all();
        $classifications = Classification::all();

        // Build keyword options from master table + distinct entered text keywords
        $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
        $kwEntered = TeleVideo::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
        $splitEntered = [];
        foreach ($kwEntered as $kwStr) {
            foreach (explode(',', $kwStr) as $piece) {
                $t = trim($piece);
                if ($t !== '') { $splitEntered[] = $t; }
            }
        }
        $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

        // Pass the data to the view
        return view('telechannels.videos.vshow', compact('news','categories','classifications','telechannels','keywords'));
    }


  public function filter(Request $request)
{
    $categories = Category::all();
    $telechannels = Telechannel::all();
    $classifications = Classification::all();
    
    // Build keyword options for dropdown
    $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
    $kwEntered = TeleVideo::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
    $splitEntered = [];
    foreach ($kwEntered as $kwStr) {
        foreach (explode(',', $kwStr) as $piece) {
            $t = trim($piece);
            if ($t !== '') { $splitEntered[] = $t; }
        }
    }
    $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

    $query = TeleVideo::with(['category', 'telechannel', 'classification', 'keyword']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('telechannels')) {
        $query->whereIn('telechannel_id', $request->telechannels);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    // Handle both single keyword and multiple keywords array
    if ($request->filled('keywords')) {
        $keywords_selected = $request->keywords;
        $query->where(function($q) use ($keywords_selected) {
            foreach ($keywords_selected as $kw) {
                $q->orWhere(function($subQ) use ($kw) {
                    $subQ->where('keyword', 'LIKE', '%' . $kw . '%')
                         ->orWhereHas('keyword', function($qq) use ($kw) {
                             $qq->where('name', 'LIKE', '%' . $kw . '%');
                         });
                });
            }
        });
    } elseif ($request->filled('keyword')) {
        // Backward compatibility for single keyword
        $kw = $request->keyword;
        $query->where(function($q) use ($kw) {
            $q->where('keyword', 'LIKE', '%' . $kw . '%')
              ->orWhereHas('keyword', function($qq) use ($kw) {
                  $qq->where('name', 'LIKE', '%' . $kw . '%');
              });
        });
    }

    // Accept both 'author' and 'auther' inputs
    if ($request->filled('author') || $request->filled('auther')) {
        $author = $request->input('author', $request->input('auther'));
        $query->where('author', 'LIKE', '%' . $author . '%');
    }

    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('date', [$request->date_from, $request->date_to]);
    }

    $news = $query->paginate(10);

    return view('telechannels.videos.vshow', compact('news', 'categories', 'telechannels', 'classifications', 'keywords'));
    
}
    

public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('telechannels.videos.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = TeleVideo::whereIn('id', $cart)->get();

    return view('telechannels.videos.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('telechannels.videos.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('telechannels.videos.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = TeleVideo::whereIn('id', $selectedNews)->get();

    return view('telechannels.videos.print', compact('newsItems'));
}
   
}