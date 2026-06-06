<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        return view('products.index', ['products' => $products]);
    }

    public function create(){
        return view('products.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            "product_name" => "required",
            "product_description" => "required",
            "product_price" => "required|decimal:2",
            "product_quantity" => "required|integer"
        ]);

        $newProduct = Product::create($data);
        return redirect()->route('product.index');
    }   

    // Update a product -> View
    public function edit(Product $product){
        $product = Product::findOrFail($product->id);
        return view('products.edit', ['product' => $product]);
    }

    // Update a product -> Action
    public function update(Request $request, Product $product){
        $data = $request->validate([
            "product_name" => "required",
            "product_description" => "required",
            "product_price" => "required|decimal:2",
            "product_quantity" => "required|integer"
        ]);

        $product->update($data);
        return redirect()->route('product.index');
    }

    // Delete a product
    public function destroy(Product $product){
        $product->delete();
        return redirect()->route('product.index');
    }

    // Show a single product
    public function show(Product $product){
        $product = Product::findOrFail($product->id);
        return view('products.show', ['product' => $product]);
    }
}