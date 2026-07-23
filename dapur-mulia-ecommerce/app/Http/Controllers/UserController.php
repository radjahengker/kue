<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = auth()->user();
        $ordersCount = Order::byUser($user->id)->count();
        $pendingOrders = Order::byUser($user->id)->pending()->count();
        $completedOrders = Order::byUser($user->id)->where('status', 'completed')->count();
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $recentOrders = Order::byUser($user->id)->latest()->take(5)->get();

        return view('customer.dashboard', compact(
            'user', 'ordersCount', 'pendingOrders', 'completedOrders',
            'wishlistCount', 'recentOrders'
        ));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $user->update($validated);

        if ($request->hasFile('avatar')) {
            $request->validate(['avatar' => 'image|mimes:jpeg,png,jpg|max:2048']);
            $avatar = $request->file('avatar');
            $avatarName = 'user_' . $user->id . '_' . time() . '.' . $avatar->extension();
            $avatar->move(public_path('uploads/avatars'), $avatarName);
            $user->update(['avatar' => $avatarName]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai!');
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui!');
    }

    public function orders()
    {
        $orders = Order::byUser(auth()->id())->latest()->paginate(10);
        return view('customer.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = Order::with('details', 'payment')->where('user_id', auth()->id())->findOrFail($id);
        return view('customer.order-detail', compact('order'));
    }

    public function orderCancel($id)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($id);
        
        if (!in_array($order->status, ['pending', 'processing'])) {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancel_reason' => 'Dibatalkan oleh customer',
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function wishlist()
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->paginate(12);

        return view('customer.wishlist', compact('wishlistItems'));
    }

    public function reviews()
    {
        $reviews = Review::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->paginate(10);

        return view('customer.reviews', compact('reviews'));
    }
}

