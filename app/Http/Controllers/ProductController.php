<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        return view('products.index');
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
}