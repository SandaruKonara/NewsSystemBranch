<?php
namespace App\Http\Controllers;

use App\Models\Newspaper;
use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Storage;
use App\Models\NewspaperData;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Keyword;
use App\Models\NewsImage;

class OCRController extends Controller
{
    // Method to show the form
    public function upload()
{
    $categories = Category::all(); // Assuming 'Category' is the model for your categories
    $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
    $keywords = Keyword::all(); // Get all keywords
    $newspapers = Newspaper::all(); // Assuming 'Classification' is the model for your classifications
    return view('newss.upload', compact('categories', 'classifications', 'keywords', 'newspapers'));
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
        'newspaper_id' => 'required|exists:newspapers,id',
        'category_id' => 'required|exists:categories,id',
        'classification_id' => 'required|exists:classifications,id',
        'page_no' => 'required|string',
        'author' => 'string|max:255',
        'keyword_ids' => 'nullable|array',
        'keyword_ids.*' => 'exists:keywords,id',
        'newspaper_date' => 'required|date',
        'pdf_document' => 'nullable|file|mimes:pdf|max:10240',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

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

    // Handle keywords: allow multiple selection but keep compatibility
    if (!empty($validatedData['keyword_ids']) && is_array($validatedData['keyword_ids'])) {
        $selectedKeywords = Keyword::whereIn('id', $validatedData['keyword_ids'])->get();
        $keywordNames = $selectedKeywords->pluck('name')->toArray();
        $validatedData['keyword'] = implode(', ', $keywordNames);
        $validatedData['keyword_id'] = (int) ($validatedData['keyword_ids'][0] ?? null);
        unset($validatedData['keyword_ids']);
    }

    // Store the news entry in the database
    $newsEntry = NewspaperData::create($validatedData);

    // Handle multiple additional images
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $index => $image) {
            $fileName = time() . '_' . $index . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('images', $fileName, 'public');
            
            NewsImage::create([
                'newspaper_data_id' => $newsEntry->id,
                'image_path' => '/storage/' . $path,
                'original_name' => $image->getClientOriginalName(),
                'sort_order' => $index
            ]);
        }
    }

    // Redirect to the upload page with success message
    return redirect()->route('newss.upload')->with('flash_message', 'News Data Saved Successfully');
}
        public function shows()
    {
        // Retrieve all news entries from the database with their images
          $news = NewspaperData::with(['images','primaryKeyword'])->orderBy('newspaper_date', 'desc')->get();
        $categories = Category::all(); // Fetch all categories from the database
        $classifications = Classification::all(); // Assuming 'Classification' is the model for your classifications
        $newspapers = Newspaper::all();  // Assuming you have a Newspaper model

        // Build keyword options from master table + distinct entered keywords
        $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
        $kwEntered = NewspaperData::whereNotNull('keyword')->where('keyword', '!=', '')->pluck('keyword')->toArray();
        $splitEntered = [];
        foreach ($kwEntered as $kwStr) {
            foreach (explode(',', $kwStr) as $piece) {
                $trimmed = trim($piece);
                if ($trimmed !== '') { $splitEntered[] = $trimmed; }
            }
        }
        $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

        // Pass the data to the view
        return view('newss.shows', compact('news','categories', 'classifications','newspapers', 'keywords'));
    }


    // public function search(Request $request)
    // {
    //     $date = $request->input('date');
    
    //     $newss = NewspaperData::whereDate('newspaper_date', $date)->paginate(10);
    
    //     return view('newss.search', compact('newss'));
    // }

public function filter(Request $request)
{
    $categories = Category::all();
    $newspapers = Newspaper::all();
    $classifications = Classification::all();
    // Build keyword options for the filter dropdown
    $kwMaster = Keyword::orderBy('name')->pluck('name')->toArray();
    $kwEntered = NewspaperData::whereNotNull('keyword')->where('keyword', '!=', '')->pluck('keyword')->toArray();
    $splitEntered = [];
    foreach ($kwEntered as $kwStr) {
        foreach (explode(',', $kwStr) as $piece) {
            $trimmed = trim($piece);
            if ($trimmed !== '') { $splitEntered[] = $trimmed; }
        }
    }
    $keywords = collect(array_unique(array_merge($kwMaster, $splitEntered)))->sort()->values();

    $query = NewspaperData::with(['category', 'newspaper','primaryKeyword']);

    if ($request->filled('categories')) {
        $query->whereIn('category_id', $request->categories);
    }

    if ($request->filled('newspapers')) {
        $query->whereIn('newspaper_id', $request->newspapers);
    }

    if ($request->filled('classifications')) {
        $query->whereIn('classification_id', $request->classifications);
    }

    // Accept both 'author' and 'auther' (form currently uses 'auther')
    if ($request->filled('author') || $request->filled('auther')) {
        $author = $request->input('author', $request->input('auther'));
        $query->where('author', 'LIKE', '%' . $author . '%');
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
        $query->whereBetween('newspaper_date', [$request->date_from, $request->date_to]);
    }

    $news = $query->paginate(10);

    return view('newss.shows', compact('news', 'categories', 'newspapers', 'classifications', 'keywords'));
    
}


public function addToCart(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Merge and avoid duplicates
    $cart = array_unique(array_merge($cart, $selectedNews));
    session(['news_cart' => $cart]);

    // Redirect to the cart page
    return redirect()->route('newss.cart.view')->with('success', 'News added to cart.');
}


public function viewCart()
{
    $cart = session()->get('news_cart', []);
    $newsItems = NewspaperData::whereIn('id', $cart)->get();

    return view('newss.cart', compact('newsItems'));
}


public function clearCart()
{
    session()->forget('news_cart');
    return redirect()->route('newss.cart.view')->with('success', 'News cart cleared.');
}

public function removeSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $cart = session()->get('news_cart', []);

    // Remove selected items
    $updatedCart = array_diff($cart, $selectedNews);
    session(['news_cart' => $updatedCart]);

    return redirect()->route('newss.cart.view')->with('success', 'Selected news removed from cart.');
}
public function printSelected(Request $request)
{
    $selectedNews = $request->input('selected_news', []);
    $newsItems = NewspaperData::whereIn('id', $selectedNews)->get();

    return view('newss.print', compact('newsItems'));
}

  
    
    }
    
    
