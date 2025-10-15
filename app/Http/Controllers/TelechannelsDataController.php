<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Telechannel;
use App\Models\TelechannelData;
use App\Models\TelechannelImage;

class TelechannelsDataController extends Controller
{
    public function upload()
{
    // Fetch all telechannels
    $telechannels = Telechannel::all();
    $categories = Category::all();
    $classifications = Classification::all();
    $keywords = Keyword::all();

    return view('telechannels.upload', compact('telechannels', 'categories', 'classifications', 'keywords'));
}

    public function scanImage(Request $request)
    {
        $request->validate([
            'image' => 'required'
        ]);

        // Decode Base64 Image
        $imageData = $request->image;
        list($type, $imageData) = explode(';', $imageData);
        list(, $imageData) = explode(',', $imageData);
        $imageData = base64_decode($imageData);
        
        // Save image temporarily
        $imagePath = storage_path('app/public/cropped_image.png');
        file_put_contents($imagePath, $imageData);

        // Perform OCR
        $ocr = new TesseractOCR($imagePath);
        $ocr->lang('eng'); // Set language if needed
        $text = $ocr->run();

        return response()->json(['text' => $text]);
    }

    public function store(Request $request)
    {
        // Validate the form inputs
        $validatedData = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'headline' => 'required|string|max:255',
            'content' => 'required|string',
            'telechannel_id' => 'required|string|max:255',
            'category_id' => 'required|string',
            'classification_id' => 'required|string',
            'date' => 'date',
            'url' => 'nullable|string',
            'youtube_channel' => 'nullable|string',
            'keyword_ids' => 'nullable|array',
            'keyword_ids.*' => 'exists:keywords,id',
            'author' => 'string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Get the first keyword for the main keyword field (for backward compatibility)
        if (!empty($validatedData['keyword_ids']) && !empty($validatedData['keyword_ids'][0])) {
            $mainKeyword = Keyword::find($validatedData['keyword_ids'][0]);
            if ($mainKeyword) {
                $validatedData['keyword'] = $mainKeyword->name;
                $validatedData['keyword_id'] = $mainKeyword->id;
            }
        }

         // Handle main image upload
         if ($request->hasFile('photo')) {
            $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $path = $request->file('photo')->storeAs('images', $fileName, 'public');
            $validatedData['photo'] = '/storage/' . $path;
        }

        // Store the news entry in the database
        $telechannelEntry = TelechannelData::create($validatedData);

        // Attach multiple keywords to the telechannel entry
        if (!empty($validatedData['keyword_ids'])) {
            $telechannelEntry->keywords()->sync($validatedData['keyword_ids']);
        }

        // Handle multiple additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $fileName = time() . '_' . $index . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('images', $fileName, 'public');
                
                TelechannelImage::create([
                    'telechannel_data_id' => $telechannelEntry->id,
                    'image_path' => '/storage/' . $path,
                    'original_name' => $image->getClientOriginalName(),
                    'sort_order' => $index
                ]);
            }
        }
    
        // Redirect to the shows page after storing the news entry
        return redirect()->route('telechannels.shows')->with('success', 'News entry created successfully!');
    }

    public function shows()
    {
        $categories = Category::all();
        $telechannels = Telechannel::all();
        $classifications = Classification::all();
        $keywords = Keyword::all();

        $news = TelechannelData::with(['category', 'telechannel', 'classification', 'primaryKeyword', 'keywords'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('telechannels.shows', compact('news', 'categories', 'telechannels', 'classifications', 'keywords'));
    }

    public function filter(Request $request)
    {
        $categories = Category::all();
        $telechannels = Telechannel::all();
        $classifications = Classification::all();
        $keywords = Keyword::all();

        $query = TelechannelData::with(['category', 'telechannel', 'classification', 'primaryKeyword', 'keywords']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('telechannels')) {
        $query->whereIn('telechannel_id', $request->telechannels);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    // Keywords: support multi-select 'keywords[]' or single 'keyword'
    $selectedKeywords = array_filter((array) $request->input('keywords', []), fn($v) => trim((string)$v) !== '');
    if (empty($selectedKeywords) && $request->filled('keyword')) {
        $selectedKeywords = [$request->keyword];
    }
    if (!empty($selectedKeywords)) {
        $query->where(function($q) use ($selectedKeywords) {
            foreach ($selectedKeywords as $kwId) {
                $kwId = trim((string)$kwId);
                if ($kwId === '') { continue; }
                
                // First try to find by keyword ID (new method)
                $keyword = \App\Models\Keyword::find($kwId);
                if ($keyword) {
                    $q->orWhereHas('keywords', function($qq) use ($keyword) {
                        $qq->where('keywords.id', $keyword->id);
                    });
                }
                
                // Also support legacy keyword text matching
                $q->orWhere('keyword', 'LIKE', '%'.$kwId.'%')
                  ->orWhereHas('primaryKeyword', function($qq) use ($kwId) {
                      $qq->where('name', 'LIKE', '%'.$kwId.'%');
                  });
            }
        });
    }

    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('date', [$request->date_from, $request->date_to]);
    }

     
    // Accept both 'author' and 'auther' inputs
    if ($request->filled('author') || $request->filled('auther')) {
        $author = $request->input('author', $request->input('auther'));
        $query->where('author', 'LIKE', '%' . $author . '%');
    }


    $news = $query->paginate(10);

    return view('telechannels.shows', compact('news', 'categories', 'telechannels', 'classifications','keywords'));
    
}
    

public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('telechannels.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = TelechannelData::whereIn('id', $cart)->get();

    return view('telechannels.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('telechannels.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('telechannels.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = TelechannelData::whereIn('id', $selectedNews)->get();

    return view('telechannels.print', compact('newsItems'));
}
   


}
