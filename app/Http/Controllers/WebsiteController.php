<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Website;
use illuminate\View\View;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    { 
        $websites=Website::all();
        return view('media/websites.index')->with('websites',$websites);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media/websites.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url|max:255'
        ]);
        
        Website::create($validatedData);
        return redirect('media/websites')->with('flash_message','Website Added Successfully!');
    }

    
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):View
    {
        $websites = Website::find($id);
        return view('media/websites.edit')->with('websites', $websites);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url|max:255'
        ]);
        
        $websites = Website::find($id);
        $websites->update($validatedData);
        return redirect('media/websites')->with('flash_message', 'Website Updated Successfully!');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Website::destroy($id);
        return redirect('media/websites')->with('flash_message', 'Website Deleted Successfully!');
    }

    
}
