<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Contact;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();
        $categories = Category::active()->parents()->ordered()->withCount('activeProducts')->get();
        $featuredProducts = Product::active()->featured()->inStock()->latest()->take(8)->get();
        $popularProducts = Product::active()->popular()->inStock()->latest()->take(8)->get();
        $newProducts = Product::active()->newProducts()->inStock()->latest()->take(8)->get();
        $discountProducts = Product::active()->discounted()->inStock()->latest()->take(8)->get();
        $testimonials = Testimonial::approved()->take(6)->get();

        return view('home.index', compact(
            'banners',
            'categories',
            'featuredProducts',
            'popularProducts',
            'newProducts',
            'discountProducts',
            'testimonials'
        ));
    }

    public function about()
    {
        $testimonials = Testimonial::approved()->take(6)->get();
        return view('about.index', compact('testimonials'));
    }

    public function contact()
    {
        return view('contacts.index');
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.');
    }

    public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create(['email' => $request->email]);

        return redirect()->back()->with('success', 'Terima kasih! Anda telah berlangganan newsletter kami.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $categoryId = $request->get('category');
        $sortBy = $request->get('sort', 'newest');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');

        $products = Product::active()->inStock();

        if ($query) {
            $products->search($query);
        }

        if ($categoryId) {
            $products->byCategory($categoryId);
        }

        if ($minPrice && $maxPrice) {
            $products->filterByPriceRange($minPrice, $maxPrice);
        }

        switch ($sortBy) {
            case 'price_low':
                $products->orderBy('price', 'asc');
                break;
            case 'price_high':
                $products->orderBy('price', 'desc');
                break;
            case 'popular':
                $products->orderBy('total_sold', 'desc');
                break;
            case 'newest':
            default:
                $products->orderBy('created_at', 'desc');
                break;
        }

        $products = $products->paginate(12);
        $categories = Category::active()->parents()->ordered()->get();

        if ($request->ajax()) {
            return view('products.search-results', compact('products'))->render();
        }

        return view('products.search', compact('products', 'categories', 'query', 'categoryId', 'sortBy'));
    }
}

