<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->take(4)->get();
        return view('home', compact('products'));
    }
    
    public function products()
    {
        $products = Product::where('is_active', true)->get();
        return view('products.index', compact('products'));
    }
    
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}