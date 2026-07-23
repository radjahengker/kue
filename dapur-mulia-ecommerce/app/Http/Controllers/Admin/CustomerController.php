<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->get('search')) {
            $query->search($request->get('search'));
        }
        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        $customers = $query->latest()->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::findOrFail($id);
        $orders = Order::byUser($id)->latest()->take(10)->get();
        $ordersCount = Order::byUser($id)->count();
        $totalSpent = Order::byUser($id)->where('payment_status', 'paid')->sum('grand_total');

        return view('admin.customers.show', compact('customer', 'orders', 'ordersCount', 'totalSpent'));
    }

    public function updateStatus(Request $request, $id)
    {
        $customer = User::findOrFail($id);
        $customer->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->orders()->delete();
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}

