<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Telechannel;
use illuminate\View\View;
use Illuminate\Http\Request;

class TelechannelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    { 
        $telechannels=Telechannel::all();
        return view('media/telechannels.index')->with('telechannels',$telechannels);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media/telechannels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse

    {
        $input = $request->all();
        Telechannel::create($input);
        return redirect('media/telechannels')->with('flash_message','telechannels Addedd!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View

    {
        $telechannels = Telechannel::find($id);
        return view('media/telechannels.show')->with('telechannels', $telechannels);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):View
    {
        $telechannels = Telechannel::find($id);
        return view('media/telechannels.edit')->with('telechannels', $telechannels);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        $telechannels = Telechannel::find($id);
        $input = $request->all();
        $telechannels->update($input);
        return redirect('media/telechannels')->with('flash_message', 'telechannels Updated!');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Telechannel::destroy($id);
        return redirect('telechannels')->with('flash_message', 'telechannels deleted!');
    }

    
}
