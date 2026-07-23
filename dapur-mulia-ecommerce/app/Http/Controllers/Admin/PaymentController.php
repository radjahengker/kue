<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Payment::with('order', 'user');

        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        $payments = $query->latest()->paginate(20);
        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with('order', 'user', 'verifier')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:verified,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        $payment->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'verified_by' => auth('admin')->id(),
            'verified_at' => now(),
        ]);

        $order = $payment->order;
        if ($validated['status'] === 'verified') {
            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'processing',
            ]);
        } else {
            $order->update(['payment_status' => 'failed']);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil ' . ($validated['status'] === 'verified' ? 'diverifikasi!' : 'ditolak!'));
    }
}

