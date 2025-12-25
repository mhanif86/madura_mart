<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        // Check if user is owner of this product
        if (Auth::user()->role === 'owner' && Auth::id() === $product->umkm->user_id) {
             // Logic specific for owner previewing their product
             // For now, just show the public view
        }
        
        $product->load(['umkm', 'images', 'categories']);
        return view('public.product_detail', compact('product'));
    }

    public function index()
    {
        if (Auth::user()->role === 'owner') {
            $umkm = Auth::user()->umkm;
            if (!$umkm) {
                return redirect()->route('owner.dashboard')->with('warning', 'Please create your UMKM profile first.');
            }
            $products = $umkm->products()->with('images')->get();
            return view('owner.products.index', compact('products'));
        }
        // Admin view logic if needed
        abort(403);
    }

    public function create()
    {
        if (!Auth::user()->umkm) {
            return redirect()->route('owner.dashboard')->with('error', 'Please create your UMKM profile first.');
        }
        if (Auth::user()->role === 'owner') {
            $categories = Category::all();
            return view('owner.products.create', compact('categories'));
        }
        abort(403);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->umkm) {
            return redirect()->route('owner.dashboard')->with('error', 'Please create your UMKM profile first.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999999',
            'stock' => 'required|integer',
            'categories' => 'array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            \Illuminate\Support\Facades\Log::info('Attempting to create product for UMKM: ' . $user->umkm->id);
            
            \Illuminate\Support\Facades\DB::transaction(function () use ($request, $user) {
                $product = $user->umkm->products()->create([
                    'name' => $request->name,
                    'description' => $request->description,
                    'price' => $request->price,
                    'stock' => $request->stock,
                ]);
                
                if ($request->has('categories')) {
                    $product->categories()->attach($request->categories);
                }

                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        try {
                            $path = $image->store('products', 'public');
                            $product->images()->create(['image_path' => $path]);
                        } catch (\Exception $e) {
                             \Illuminate\Support\Facades\Log::error('Image upload failed: ' . $e->getMessage());
                             // Continue but log error, or throw to rollback? Better to throw.
                             throw new \Exception('Failed to upload image: ' . $image->getClientOriginalName());
                        }
                    }
                }
            });

            return redirect()->route('products.index')->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Product creation failed: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());
            
            return back()
                ->withErrors(['msg' => 'Error: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Product $product)
    {
        if (Auth::user()->id !== $product->umkm->user_id) {
            abort(403);
        }
        $categories = Category::all();
        return view('owner.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if (Auth::user()->id !== $product->umkm->user_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999999',
            'stock' => 'required|integer',
            'categories' => 'array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product->update($request->only(['name', 'description', 'price', 'stock']));

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if (Auth::user()->id !== $product->umkm->user_id) {
            abort(403);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
