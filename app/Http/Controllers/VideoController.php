<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Socialmedia;
class VideoController extends Controller
{
    // Show video upload form
    public function create()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $socialmedias = Socialmedia::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('socialmedia.videos.vupload', compact('categories', 'classifications', 'keywords', 'socialmedias'));
       
    }

    // Handle the video upload
    public function vstore(Request $request)
{
    // Validate the form inputs
    $validatedData = $request->validate([
        'video' => 'nullable|mimes:mp4,avi,mkv,mov,flv,wmv|max:51200', // Allow multiple video formats, max 50MB
        'url' => 'nullable|url', // Validate URL
        'socialmedia_id' => 'required|string',
        'headline' => 'required|string|max:255',
        'content' => 'required|string',
        'category_id' => 'required|string',
        'classification_id' => 'required|string',
        'date' => 'date',
        'keyword_ids' => 'nullable|array',
        'keyword_ids.*' => 'exists:keywords,id',
        'author' => 'string',
    ]);

    // Handle video upload
    if ($request->hasFile('video')) {
        $videoFileName = time() . '_' . $request->file('video')->getClientOriginalName();
        $videoPath = $request->file('video')->storeAs('videos', $videoFileName, 'public');
        $validatedData['video'] = $videoPath; // Store relative path without /storage/ prefix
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
    Video::create($validatedData);

    // Redirect with success message
    return redirect()->route('socialmedia.videos.vupload')->with('flash_message', 'Video Data Saved Successfully');
}


    public function vshow()
    {
        // Retrieve all news entries with proper eager loading
        $news = Video::with(['category', 'classification', 'socialmedia', 'primaryKeyword'])->get();
        $socialmedias = Socialmedia::all();
        $categories = Category::all();
        $classifications = Classification::all();

        // Pass the data to the view
        return view('socialmedia.videos.vshow', compact('news','socialmedias','categories','classifications'));
    }

 public function update(Request $request, $id)
{
    $news = Video::findOrFail($id);

   $validated = $request->validate([
        'headline' => 'required|string|max:255',
        'content' => 'required|string',
        'socialmedia_id' => 'required|exists:socialmedias,id',
        'category_id' => 'required|exists:categories,id',
        'classification_id' => 'required|exists:classifications,id',
        'keyword' => 'required|string|max:255',
        'author' => 'nullable|string',
        'url' => 'nullable|string',
        'video' => 'nullable|mimes:mp4,avi,mkv,mov,flv,wmv|max:51200',
    ]);

    // If video is uploaded, update it
    if ($request->hasFile('video')) {
        $fileName = time() . '_' . $request->file('video')->getClientOriginalName();
        $path = $request->file('video')->storeAs('videos', $fileName, 'public');
        $validated['video'] = $path; // Store relative path without /storage/ prefix
    }

    $news->update($validated);

    return redirect()->back()->with('success', 'News updated successfully.');
}

public function destroy($id)
{
    $news = Video::findOrFail($id);
    $news->delete();

    return redirect()->back()->with('success', 'News deleted successfully.');
}

      public function filter(Request $request)
    {
        $categories = Category::all();
        $socialmedias = Socialmedia::all();
        $classifications = Classification::all();  

        $query = Video::with(['category', 'classification','Socialmedia']);

        if ($request->filled('categories')) {
            $query->whereIn('category_id', $request->categories);
        }
        if ($request->filled('socialmedias')) {
            $query->whereIn('socialmedia_id', $request->socialmedias);
        }
        if ($request->filled('classifications')) {
            $query->whereIn('classification_id', $request->classifications);
        }
        if ($request->filled('keyword')) {
            $query->where('keyword', 'LIKE', '%' . $request->keyword . '%');
        }
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('date', [$request->date_from, $request->date_to]);
        }
        $news = $query->paginate(10);
        return view('socialmedia.videos.vshow', compact('news', 'categories', 'socialmedias', 'classifications'));     
    }

    public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);
    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);
    // Redirect to the cart page
    return redirect()->route('socialmedia.videos.cart.view')->with('success', 'News added to cart.');
}
public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = Video::whereIn('id', $cart)->get();

    return view('socialmedia.videos.cart', compact('newsItems'));
}
public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('socialmedia.videos.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('socialmedia.videos.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = Video::whereIn('id', $selectedNews)->get();

    return view('socialmedia.videos.print', compact('newsItems'));
}
}