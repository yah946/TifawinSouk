<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('/category/categories',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/category/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(rules: [
            'name' => 'required|max:70',
            'description' => 'nullable',
        ]);

        Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'slug' => str_replace(' ','_',strtolower($validated['name'])).random_int(0,10),
        ]);
        return redirect('/category/categories')->with('success', 'Product created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('/category/update',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(rules: [
            'name' => 'max:70',
            'description' => 'nullable',
        ]);
        // dd($validated);
        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'slug' => str_replace(' ','_',strtolower($validated['name'])).random_int(0,10),
        ]);
        return redirect('/category/categories')->with('success', 'Product has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success','product has been deleted');
    }
}
