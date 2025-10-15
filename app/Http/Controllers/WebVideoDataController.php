<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebVideo;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Website;

class WebVideoDataController extends Controller
{
    // Show video upload form
    public function create()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $websites = Website::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('websites.videos.vupload', compact('categories', 'classifications', 'keywords', 'websites'));
       
    }

    // Handle the video upload
    public function vstore(Request $request)
{
    // Validate the form inputs
    $validatedData = $request->validate([
        'video' => 'nullable|mimes:mp4,avi,mkv,mov,flv,wmv|max:51200', // Allow multiple video formats, max 50MB
        'url' => 'nullable|url', // Validate URL
        'website_id' => 'required|string',
        'headline' => 'required|string|max:255',
        'content' => 'required|string',
        'date' => 'date',
        'keyword_ids' => 'nullable|array',
        'keyword_ids.*' => 'exists:keywords,id',
        'author' => 'string',
        'category_id' => 'required|string',
        'classification_id' => 'required|string',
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
        unset($validatedData['keyword_ids']);
    }

    // Author field is already correctly named

    // Store the data in the database
    WebVideo::create($validatedData);

    // Redirect with success message
    return redirect()->route('websites.videos.vupload')->with('flash_message', 'Video Data Saved Successfully');
}


      public function vshow()
{
    $videos = WebVideo::all();
    $websites = Website::all();
    $categories = Category::all();
    $classifications = Classification::all();

    return view('websites.videos.vshow', compact('videos', 'websites', 'categories', 'classifications'));
}
 public function filter(Request $request)
{
    $categories = Category::all();
    $websites = Website::all();
    $classifications = Classification::all();

    $query = WebVideo::with(['category', 'website', 'classification']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('websites')) {
        $query->whereIn('website_id', $request->websites);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    if ($request->filled('author')) {
        $query->where('author', 'LIKE', '%' . $request->author . '%');
    }

    if ($request->filled('keyword')) {
        $query->where('keyword', 'LIKE', '%' . $request->keyword . '%');
    }

    $videos = $query->paginate(10);

    return view('websites.videos.vshow', compact('videos', 'categories', 'websites', 'classifications'));
}





public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('websites.videos.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = WebVideo::whereIn('id', $cart)->get();

    return view('websites.videos.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('websites.videos.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('websites.videos.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = WebVideo::whereIn('id', $selectedNews)->get();

    return view('websites.videos.print', compact('newsItems'));
}
}