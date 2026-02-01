<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('welcome',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories=Category::all();
        return view('/product/create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(rules: [
            'name' => 'required|max:70',
            'category_id' =>'required|integer|gt:0',
            'description' => 'nullable',
            'stock' => 'required|integer|gt:0',
            'price' => 'required|numeric|gt:0',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);
        $path = $request->file('image')->store('products', 'public');

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'stock' => $validated['stock'],
            'price' => $validated['price'],
            'reference' => str_replace(' ','_',strtolower($validated['name'])) . $validated['price'],
            'image_path' => $path
        ]);
        return redirect('/product/products')->with('success', 'Product created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $products = Product::all();
        return view('/product/products',compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories=Category::all();
        return view('/product/update',compact('categories','product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate(rules: [
            'name' => 'max:70',
            'category_id' =>'integer|gt:0',
            'description' => 'nullable',
            'stock' => 'integer|gt:0',
            'price' => 'numeric|gt:0',
            'image_path' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);
        if($request->hasFile('image_path')){
            if($product->image_path) Storage::disk('public')->delete($product->image_path);
            $validated['image_path'] = $request->file('image_path')->store('products','public');
        }else{
            $validated['image_path']= $request['current_image'];
        }
        // dd($validated);
        $product->update(
            $validated
        );
        return redirect('/product/products')->with('success', 'Product has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success','product has been deleted');
    }
}
