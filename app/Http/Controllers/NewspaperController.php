<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Newspaper;
use illuminate\View\View;
use Illuminate\Http\Request;

class NewspaperController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    { 
        $newspapers=Newspaper::all();
        return view('media/newspapers.index')->with('newspapers',$newspapers);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media/newspapers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse

    {
        $input = $request->all();
        Newspaper::create($input);
        return redirect('media/newspapers')->with('flash_message','Newspaper Addedd!');
        
    }

    /**
     * Display the specified resource.
     */
    
     

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):View
    {
        $newspapers = Newspaper::find($id);
        return view('media/newspapers.edit')->with('newspapers', $newspapers);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        $newspapers = Newspaper::find($id);
        $input = $request->all();
        $newspapers->update($input);
        return redirect('media/newspapers')->with('flash_message', 'Newspaper Updated!');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Newspaper::destroy($id);
        return redirect('newspapers')->with('flash_message', 'Newspaper deleted!');
    }


   Public function search(Request $request)
    {
        $search = $request->input('search');
        
        // Search query for 'name' column
        if ($search) {
            $newspapers = Newspaper::where('name', 'LIKE', '%' . $search . '%')->get();
        } else {
            $newspapers = Newspaper::all();
        }

        return view('newspaper.index', compact('newspapers'));
    }
}
