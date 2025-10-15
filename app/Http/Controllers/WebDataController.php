<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Storage;
use App\Models\Website;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\Webdata;
use App\Models\WebImage;

class WebDataController extends Controller
{


    // Method to show the form
    public function webupload()
    {
        $categories = Category::all(); // Assuming 'Category' is the model for your categories
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $keywords = Keyword::all(); // Get all keywords
        $websites = Website::all(); // Assuming 'socialmedia name' is the model for your socialmedias
        return view('websites.webupload', compact('categories', 'classifications', 'keywords', 'websites'));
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

    public function webstore(Request $request)
    {
        // Validate the form inputs
        $validatedData = $request->validate([
            'headline' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string',
            'keyword_ids' => 'nullable|array',
            'keyword_ids.*' => 'exists:keywords,id',
            'website_id' => 'required|string|max:255',
            'url' => 'required|string',
            'category_id' => 'required|string',
            'classification_id' => 'required|string',
            'date' => 'string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_document' => 'nullable|file|mimes:pdf|max:10240',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Map author to auther for database compatibility
        $validatedData['auther'] = $validatedData['author'];
        unset($validatedData['author']);

        // Handle main image upload
        if ($request->hasFile('photo')) {
            $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $path = $request->file('photo')->storeAs('images', $fileName, 'public');
            $validatedData['photo'] = '/storage/' . $path;
        }

        // Handle optional PDF upload
        if ($request->hasFile('pdf_document')) {
            $pdfFileName = time() . '_' . $request->file('pdf_document')->getClientOriginalName();
            $pdfPath = $request->file('pdf_document')->storeAs('documents', $pdfFileName, 'public');
            $validatedData['pdf_document'] = '/storage/' . $pdfPath;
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
        $webEntry = WebData::create($validatedData);

        // Handle multiple additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $fileName = time() . '_' . $index . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('images', $fileName, 'public');
                
                WebImage::create([
                    'web_data_id' => $webEntry->id,
                    'image_path' => '/storage/' . $path,
                    'original_name' => $image->getClientOriginalName(),
                    'sort_order' => $index
                ]);
            }
        }
    
         
        // Redirect to the show page after storing the news entry
        return redirect()->route('websites.webupload')->with('flash_message', 'News Data Saved Successfully');
    
        } 

        public function webshows()
    {
        $categories = Category::all(); 
        // Retrieve all news entries from the database with their images
        $news = WebData::with(['images','website','category','classification','primaryKeyword'])->get();
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $websitename = Website::all(); // Fetch all websites

        // Build keyword options (master + entered distinct text keywords)
        $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
        $kwEntered = WebData::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
        $splitEntered = [];
        foreach ($kwEntered as $kwStr) {
            foreach (explode(',', $kwStr) as $piece) {
                $t = trim($piece);
                if ($t !== '') { $splitEntered[] = $t; }
            }
        }
        $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

        // Pass the data to the view
        return view('websites.webshows', compact('news','categories','websitename','classifications','keywords'));
    }


   public function filter(Request $request)
{
    $categories = Category::all();
   
    
    $websitename = Website::all(); // 
    $classifications = Classification::all();

    // Build keyword options for dropdown
    $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
    $kwEntered = WebData::whereNotNull('keyword')->where('keyword','!=','')->pluck('keyword')->toArray();
    $splitEntered = [];
    foreach ($kwEntered as $kwStr) {
        foreach (explode(',', $kwStr) as $piece) {
            $t = trim($piece);
            if ($t !== '') { $splitEntered[] = $t; }
        }
    }
    $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

    $query = WebData::with(['category', 'website', 'classification','primaryKeyword']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('websites')) {
        $query->whereIn('website_id', $request->websites);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    // Accept both 'author' and 'auther'
    if ($request->filled('author') || $request->filled('auther')) {
        $author = $request->input('author', $request->input('auther'));
        $query->where('auther', 'LIKE', '%' . $author . '%');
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


    $news = $query->paginate(10);

    return view('websites.webshows', compact('news', 'categories', 'websitename', 'classifications','keywords'));
}




public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('websites.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = WebData::whereIn('id', $cart)->get();

    return view('websites.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('websites.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('websites.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = WebData::whereIn('id', $selectedNews)->get();

    return view('websites.print', compact('newsItems'));
}
    

   
    }