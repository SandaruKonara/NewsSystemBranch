<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Socialmedia;
use illuminate\View\View;
use Illuminate\Http\Request;

class SocialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    { 
        $socialmedias=Socialmedia::all();
        return view('media/socialmedias.index')->with('socialmedias',$socialmedias);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media/socialmedias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse

    {
        $input = $request->all();
        Socialmedia::create($input);
        return redirect('media/socialmedias')->with('flash_message','socialmedia Addedd!');
        
    }

    
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):View
    {
        $socialmedias = Socialmedia::find($id);
        return view('media/socialmedias.edit')->with('socialmedias', $socialmedias);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        $socialmedias = Socialmedia::find($id);
        $input = $request->all();
        $socialmedias->update($input);
        return redirect('media/socialmedias')->with('flash_message', 'socialmedia Updated!');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Socialmedia::destroy($id);
        return redirect('socialmedias')->with('flash_message', 'socialmedia deleted!');
    }

    
}
