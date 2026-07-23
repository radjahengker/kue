<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Contact;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $totalCategories = \App\Models\Category::count();
        $totalCustomers = User::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::pending()->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('grand_total');
        $unreadMessages = Contact::unread()->count();
        $pendingPayments = Payment::pending()->count();

        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $topProducts = Product::active()->orderBy('total_sold', 'desc')->take(5)->get();
        $recentCustomers = User::latest()->take(5)->get();

        // Sales chart data (last 30 days)
        $salesData = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Order status distribution
        $orderStatuses = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'activeProducts', 'totalCategories',
            'totalCustomers', 'totalOrders', 'pendingOrders',
            'totalRevenue', 'unreadMessages', 'pendingPayments',
            'recentOrders', 'topProducts', 'recentCustomers',
            'salesData', 'orderStatuses'
        ));
    }
}

