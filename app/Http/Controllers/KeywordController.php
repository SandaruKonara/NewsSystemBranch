<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\Keyword;
use Illuminate\View\View;
use Illuminate\Http\Request;

class KeywordController extends Controller
{
    public function index(): View
    {
        $keywords = Keyword::all();
        return view('keywords.index')->with('keywords', $keywords);
    }

    public function create()
    {
        return view('keywords.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Validate form inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        // Save data to database
        Keyword::create([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'description' => $request->description,
        ]);

        return redirect('keywords')->with('flash_message', 'Keyword added successfully!');
    }

    public function show(string $id): View
    {
        $keyword = Keyword::find($id);
        return view('keywords.show')->with('keyword', $keyword);
    }

    public function edit(string $id): View
    {
        $keyword = Keyword::find($id);
        return view('keywords.edit')->with('keyword', $keyword);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        // Validate form inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        $keyword = Keyword::find($id);
        $keyword->update([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'description' => $request->description,
        ]);

        return redirect('keywords')->with('flash_message', 'Keyword updated successfully!');
    }

    public function destroy(string $id): RedirectResponse
    {
        Keyword::destroy($id);
        return redirect('keywords')->with('flash_message', 'Keyword deleted successfully!');
    }
}
