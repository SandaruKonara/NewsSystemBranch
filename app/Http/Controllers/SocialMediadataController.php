<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Storage;
use App\Models\SocialMediaData;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Socialmedia;
use App\Models\SocialMediaImage;

class SocialMediadataController extends Controller
{

    // Method to show the form
    public function supload()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $socialmedias = Socialmedia::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('socialmedia.upload', compact('categories', 'classifications', 'keywords', 'socialmedias'));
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

    public function sstore(Request $request)
    {
        // Validate the form inputs
        $validatedData = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'headline' => 'required|string|max:255',
            'content' => 'required|string',
            'socialmedia_id' => 'required|integer|exists:socialmedias,id',
            'category_id' => 'required|integer|exists:categories,id',
            'classification_id' => 'required|integer|exists:classifications,id',
            'date' => 'date',
            'url' => 'nullable|string',
            'keyword_ids' => 'nullable|array',
            'keyword_ids.*' => 'exists:keywords,id',
            'author' => 'string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

         // Handle main image upload
        if ($request->hasFile('photo')) {
                $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
                $path = $request->file('photo')->storeAs('images', $fileName, 'public');
                $validatedData['photo'] = '/storage/' . $path;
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
            $socialMediaEntry = SocialMediaData::create($validatedData);

            // Handle multiple additional images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $fileName = time() . '_' . $index . '_' . $image->getClientOriginalName();
                    $path = $image->storeAs('images', $fileName, 'public');
                    
                    SocialMediaImage::create([
                        'socialmedia_data_id' => $socialMediaEntry->id,
                        'image_path' => '/storage/' . $path,
                        'original_name' => $image->getClientOriginalName(),
                        'sort_order' => $index
                    ]);
                }
            }
    
         
        // Redirect to the show page after storing the news entry
        return redirect()->route('socialmedia.upload')->with('flash_message', 'News Data Saved Successfully');
    
        } 




        public function sshows()
    {
        // Retrieve all news entries from the database with their images and relations
        $news = SocialMediaData::with(['images','socialmedia','category','classification','primaryKeyword'])->get();
        $socialmedias = Socialmedia::all();
        $categories = Category::all();
        $classifications = Classification::all();

        // Build keyword options from master table + distinct entered text keywords
        $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
        $kwEntered = SocialMediaData::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
        $splitEntered = [];
        foreach ($kwEntered as $kwStr) {
            foreach (explode(',', $kwStr) as $piece) {
                $t = trim($piece);
                if ($t !== '') { $splitEntered[] = $t; }
            }
        }
        $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

        // Pass the data to the view
        return view('socialmedia.shows', compact('news','socialmedias','categories','classifications','keywords'));
    }


    public function update(Request $request, $id)
{
    $news = SocialMediaData::findOrFail($id);
   $validated = $request->validate([
        'headline' => 'required|string|max:255',
        'content' => 'required|string',
        'socialmedia_id' => 'required|exists:socialmedias,id',
        'category_id' => 'required|exists:categories,id',
        'classification_id' => 'required|exists:classifications,id',
        'keyword' => 'required|string|max:255',
        'author' => 'nullable|string',
        'url' => 'nullable|string',
        'photo' => 'nullable|image|max:2048',
    ]);

    // If photo is uploaded, update it
    if ($request->hasFile('photo')) {
        $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
        $path = $request->file('photo')->storeAs('images', $fileName, 'public');
        $validated['photo'] = '/storage/' . $path;
    }

    $news->update($validated);
    return redirect()->back()->with('success', 'News updated successfully.');
}

public function destroy($id)
{
    $news = SocialMediaData::findOrFail($id);
    $news->delete();
    return redirect()->back()->with('success', 'News deleted successfully.');
}


     public function filter(Request $request)
{
    $categories = Category::all();
    $socialmedias = Socialmedia::all();
    $classifications = Classification::all();

    // Build keyword options for dropdown
    $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
    $kwEntered = SocialMediaData::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
    $splitEntered = [];
    foreach ($kwEntered as $kwStr) {
        foreach (explode(',', $kwStr) as $piece) {
            $t = trim($piece);
            if ($t !== '') { $splitEntered[] = $t; }
        }
    }
    $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

    $query = SocialMediaData::with(['category', 'socialmedia','classification','primaryKeyword']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('socialmedias')) {
        $query->whereIn('socialmedia_id', $request->socialmedias);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    // Handle both single keyword and multiple keywords array
    if ($request->filled('keywords')) {
        $keywords = $request->keywords;
        $query->where(function($q) use ($keywords) {
            foreach ($keywords as $kw) {
                $q->orWhere(function($subQ) use ($kw) {
                    $subQ->where('keyword', 'LIKE', '%' . $kw . '%')
                         ->orWhereHas('primaryKeyword', function($qq) use ($kw) {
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
              ->orWhereHas('primaryKeyword', function($qq) use ($kw) {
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

    return view('socialmedia.shows', compact('news', 'categories', 'socialmedias', 'classifications','keywords'));
    
}
    

public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('socialmedia.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = SocialMediaData::whereIn('id', $cart)->get();

    return view('socialmedia.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('socialmedia.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('socialmedia.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = SocialMediaData::whereIn('id', $selectedNews)->get();

    return view('socialmedia.print', compact('newsItems'));
}
   

    
    }
    
    
