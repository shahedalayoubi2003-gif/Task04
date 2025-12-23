<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }


    public function create()
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());
        return redirect()->route('products.index')
                         ->with('success', 'Product added successfully');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name'  => 'required|string|min:2|max:255',
        'price' => 'required|numeric|gte:0',
    ]);

    $product = Product::findOrFail($id);
    $product->update($validated);

    return redirect()->route('products.index')
    ->with('success', 'Product updated successfully');

}



    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
