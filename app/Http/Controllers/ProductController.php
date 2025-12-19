<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use DB;

class ProductController extends Controller
{
    // Show the add form + product list
    public function index()
    {
        $products = Product::with('images')->latest()->get();
        return view('admin-add-product', compact('products'));
    }

    // Store product and images
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]);

        // Enforce max 4 files
        $files = $request->file('images', []);
        if (count($files) > 4) {
            return redirect()->back()->with('error', 'You can upload maximum 4 images.');
        }

        DB::beginTransaction();
        try {
            $product = Product::create([
                'title' => $request->title,
                'category' => $request->category,
                'price' => $request->price,
                'description' => $request->description,
                'stock' => $request->stock,
                'slug' => Str::slug($request->title) . '-' . uniqid(),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('products', $filename, 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.add.product')->with('success', 'Product added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
