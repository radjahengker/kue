<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->inStock();

        $categoryId = $request->get('category');
        $sortBy = $request->get('sort', 'newest');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');

        if ($categoryId) {
            $query->byCategory($categoryId);
        }

        if ($minPrice && $maxPrice) {
            $query->filterByPriceRange($minPrice, $maxPrice);
        }

        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('total_sold', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12);
        $categories = Category::active()->parents()->ordered()->withCount('activeProducts')->get();

        return view('products.index', compact('products', 'categories', 'categoryId', 'sortBy'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->active()->firstOrFail();
        $reviews = Review::where('product_id', $product->id)->approved()->with('user')->latest()->get();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'reviews', 'relatedProducts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        $products = Product::active()->inStock()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('products.category', compact('category', 'products'));
    }

    public function review(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($productId);

        $review = Review::create([
            'product_id' => $productId,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => 'pending',
        ]);

        // Update product rating
        $avgRating = Review::where('product_id', $productId)->approved()->avg('rating');
        $totalReviews = Review::where('product_id', $productId)->approved()->count();
        $product->update([
            'rating' => $avgRating ?? 0,
            'total_reviews' => $totalReviews,
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda telah dikirim dan menunggu persetujuan.');
    }

    public function addToWishlist($productId)
    {
        $wishlist = \App\Models\Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $productId,
        ]);

        return response()->json(['success' => true, 'message' => 'Produk ditambahkan ke wishlist!']);
    }

    public function removeFromWishlist($productId)
    {
        \App\Models\Wishlist::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Produk dihapus dari wishlist!']);
    }
}

