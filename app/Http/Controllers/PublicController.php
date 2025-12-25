<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['umkm', 'images', 'categories']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('umkm', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('categories', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        if ($request->has('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('welcome', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['umkm', 'images', 'categories']);
        return view('public.product_detail', compact('product'));
    }
}
