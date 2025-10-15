<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Classification;
use illuminate\View\View;
use Illuminate\Http\Request;

class ClassificationController extends Controller
{   public function index()
    {
        $classification = Classification::all(); // Fetch data from the database
        return view('classifications.index', compact('classification')); // Pass it to the view
    }
    public function create()
    {
        return view('classifications.create');
    }
    public function store(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
            'Color' => 'required|string|max:7', // Hex color code
        ]);

        // Save data to database
        Classification::create([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'Color' => $request->Color, // Ensure column name is correct
        ]);

        return redirect()->back()->with('success', 'Classification added successfully!');
    }
    public function show(string $id): View
    {
        $classification = Classification::find($id);
        return view('classification.show')->with('classification', $classification);
    }
    public function edit(string $id):View
    {
        $classifications = Classification::find($id);
        return view('classification.edit')->with('classifications', $classifications);
    }
    public function update(Request $request, string $id):RedirectResponse
    {
        $classification = Classification::find($id);
        $input = $request->all();
        $classification->update($input);
        return redirect('classifications')->with('flash_message', 'Classification Updated!');  
    }
    public function destroy(string $id): RedirectResponse
    {
        Classification::destroy($id);
        return redirect('classifications')->with('flash_message', 'classification deleted!');
    }   
}
