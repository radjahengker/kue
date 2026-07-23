<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ShareDataMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $categories = Category::active()->parents()->ordered()->get();
        View::share('globalCategories', $categories);

        $settings = Setting::get()->pluck('value', 'key_name');
        View::share('settings', $settings);

        $cartCount = 0;
        if (auth()->check()) {
            $cartCount = Cart::byUser(auth()->id())->sum('quantity');
        }
        View::share('cartCount', $cartCount);

        return $next($request);
    }
}

