<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->get('search')) {
            $query->search($request->get('search'));
        }
        if ($request->get('category_id')) {
            $query->byCategory($request->get('category_id'));
        }
        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::ordered()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::ordered()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,draft',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'product_' . time() . '_' . Str::random(10) . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $imageName);
            $validated['image'] = $imageName;
        }

        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        $validated['has_discount'] = !empty($validated['discount_price']) && $validated['discount_price'] > 0;
        
        if ($validated['has_discount'] && $validated['price'] > 0) {
            $validated['discount_percent'] = round((($validated['price'] - $validated['discount_price']) / $validated['price']) * 100);
        }

        $product = Product::create($validated);

        return redirect()->route('admin.products.edit', $product->id)
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::ordered()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,draft',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && $product->image != 'default-product.png') {
                $oldImagePath = public_path('uploads/products/' . $product->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $image = $request->file('image');
            $imageName = 'product_' . time() . '_' . Str::random(10) . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $imageName);
            $validated['image'] = $imageName;
        }

        $validated['has_discount'] = !empty($validated['discount_price']) && $validated['discount_price'] > 0;
        
        if ($validated['has_discount'] && $validated['price'] > 0) {
            $validated['discount_percent'] = round((($validated['price'] - $validated['discount_price']) / $validated['price']) * 100);
        } else {
            $validated['discount_percent'] = 0;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image && $product->image != 'default-product.png') {
            $imagePath = public_path('uploads/products/' . $product->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function uploadImages(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        foreach ($request->file('images') as $image) {
            $imageName = 'product_gallery_' . time() . '_' . Str::random(10) . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $imageName);
            
            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imageName,
            ]);
        }

        return redirect()->back()->with('success', 'Gambar berhasil diupload!');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        
        $imagePath = public_path('uploads/products/' . $image->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $image->delete();

        return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
    }
}

