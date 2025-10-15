<?php

namespace App\Http\Controllers;
use illuminate\Http\RedirectResponse;
use App\Models\Category;
use illuminate\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{   public function index():View
    { 
        $categories=Category::all();
        return view('categories.index')->with('categories',$categories);
   }
    public function create()
    {
        return view('categories.create');
    }
    public function store(Request $request):RedirectResponse
    {
        $input = $request->all();
        Category::create($input);
        return redirect('categories')->with('flash_message','Category Addedd!');   
    }
    public function show(string $id): View
    {
        $categories = Category::find($id);
        return view('categories.show')->with('categories', $categories);
    }
    public function edit(string $id):View
    {
        $categories = Category::find($id);
        return view('categories.edit')->with('categories', $categories);
    }
    public function update(Request $request, string $id):RedirectResponse
    {
        $categories = Category::find($id);
        $input = $request->all();
        $categories->update($input);
        return redirect('categories')->with('flash_message', 'Category Updated!');  
    }
    public function destroy(string $id): RedirectResponse
    {
        Category::destroy($id);
        return redirect('categories')->with('flash_message', 'Category deleted!');
    }   
}
