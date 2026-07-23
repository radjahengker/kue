<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }
        if ($request->get('payment_status')) {
            $query->where('payment_status', $request->get('payment_status'));
        }
        if ($request->get('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('customer_phone', 'LIKE', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('details', 'payment', 'user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,completed,cancelled',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $data = ['status' => $validated['status']];

        if ($request->has('admin_notes')) {
            $data['admin_notes'] = $validated['admin_notes'];
        }

        switch ($validated['status']) {
            case 'shipped':
                $data['shipped_at'] = now();
                break;
            case 'delivered':
            case 'completed':
                $data['delivered_at'] = now();
                break;
            case 'cancelled':
                $data['cancelled_at'] = now();
                $data['cancel_reason'] = $request->cancel_reason ?? 'Dibatalkan oleh admin';
                break;
        }

        $order->update($data);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->details()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}

