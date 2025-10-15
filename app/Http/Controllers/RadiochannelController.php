<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Radiochannel;
use illuminate\View\View;
use Illuminate\Http\Request;

class RadiochannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    { 
        $radiochannels=Radiochannel::all();
        return view('media/radiochannels.index')->with('radiochannels',$radiochannels);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media/radiochannels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse

    {
        $input = $request->all();
        Radiochannel::create($input);
        return redirect('media/radiochannels')->with('flash_message','radiochannel Addedd!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View

    {
        $radiochannels = Radiochannel::find($id);
        return view('media/radiochannels.show')->with('radiochannels', $radiochannels);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):View
    {
        $radiochannels = Radiochannel::find($id);
        return view('media/radiochannels.edit')->with('radiochannels', $radiochannels);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        $radiochannels = Radiochannel::find($id);
        $input = $request->all();
        $radiochannels->update($input);
        return redirect('media/radiochannels')->with('flash_message', 'radiochannel Updated!');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Radiochannel::destroy($id);
        return redirect('radiochannels')->with('flash_message', 'radiochannel deleted!');
    }

    
}
