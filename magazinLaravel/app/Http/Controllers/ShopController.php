<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ShopController extends Controller
{
    public function categories()
    {
        $categories = Category::all();
        return view('shop.categories', compact('categories'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id);
        $products = $category->products;
        return view('shop.category', compact('category', 'products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('shop.product', compact('product'));
    }
}