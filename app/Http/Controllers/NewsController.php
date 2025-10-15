<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsEntry;

class NewsController extends Controller
{
    // Method to show the form
    public function create()
    {
        return view('news.create');
    }

    // Method to store the news entry
    public function store(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'url' => 'required|url',
            'headline' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'classification' => 'required|string',
            'newspaper_name' => 'required|string|max:255',
            'page_no' => 'required|integer',
            'newspaper_date' => 'required|date',
        ]);

        // Store the news entry in the database
        NewsEntry::create([
            'url' => $request->input('url'),
            'headline' => $request->input('headline'),
            'content' => $request->input('content'),
            'category' => $request->input('category'),
            'classification' => $request->input('classification'),
            'newspaper_name' => $request->input('newspaper_name'),
            'page_no' => $request->input('page_no'),
            'newspaper_date' => $request->input('newspaper_date')
        ]);

        // Redirect to the show page after storing the news entry
        return redirect()->route('news.create');
    }

    // Method to display the news entries
    public function show()
    {
        // Retrieve all news entries from the database
        $news = NewsEntry::all();

        // Pass the data to the view
        return view('news.show', compact('news'));
    }

    public function saveScreenshot(Request $request)
{
    // Validate the incoming request
    $request->validate([
        'screenshot' => 'required|string',  // Ensure screenshot data is a base64 string
    ]);

    // Get the base64 image data
    $imageData = $request->input('screenshot');
    
    // Remove the "data:image/png;base64," part from the string
    $imageData = str_replace('data:image/png;base64,', '', $imageData);

    // Decode the base64 string into raw image data
    $image = base64_decode($imageData);

    // Generate a unique name for the image
    $imageName = 'screenshot_' . time() . '.png';

    // Store the image in the 'public/screenshots' directory
    $path = public_path('screenshots/' . $imageName);

    // Save the image to the file system
    file_put_contents($path, $image);

    // Optionally, you can save the path to the database (for example, in the 'news' table)
    $news = new NewsEntry();
    $news->screenshot_path = 'screenshots/' . $imageName;  // Save the relative image path
    $news->save();

    // Respond with a success message
    return response()->json([
        'message' => 'Screenshot saved successfully!',
        'screenshot_path' => $path,
    ]);
}
}