<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::byUser(auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->subtotal;
        });

        $shippingCost = (int) Setting::getValue('shipping_cost', 15000);
        $freeShippingMin = (int) Setting::getValue('free_shipping_min', 150000);

        if ($subtotal >= $freeShippingMin) {
            $shippingCost = 0;
        }

        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingCost', 'freeShippingMin', 'total'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:100',
            'shipping_address' => 'required|string',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $cartItems = Cart::byUser(auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->subtotal;
        });

        $shippingCost = (int) Setting::getValue('shipping_cost', 15000);
        $freeShippingMin = (int) Setting::getValue('free_shipping_min', 150000);

        if ($subtotal >= $freeShippingMin) {
            $shippingCost = 0;
        }

        $total = $subtotal + $shippingCost;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_amount' => 0,
                'grand_total' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $validated['payment_method'],
                'shipping_method' => $validated['shipping_method'],
                'shipping_address' => $validated['shipping_address'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? auth()->user()->email,
                'notes' => $validated['notes'],
            ]);

            foreach ($cartItems as $item) {
                $price = $item->product->has_discount && $item->product->discount_price > 0
                    ? $item->product->discount_price
                    : $item->product->price;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->image,
                    'quantity' => $item->quantity,
                    'price' => $price,
                    'subtotal' => $price * $item->quantity,
                ]);

                // Update stock
                $item->product->decrement('stock', $item->quantity);
                $item->product->increment('total_sold', $item->quantity);
            }

            // Clear cart
            Cart::byUser(auth()->id())->delete();

            DB::commit();

            return redirect()->route('checkout.payment', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function payment($orderId)
    {
        $order = Order::with('details')->findOrFail($orderId);

        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        return view('checkout.payment', compact('order'));
    }

    public function paymentConfirm(Request $request, $orderId)
    {
        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'transfer_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($orderId);

        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        $proofFile = $request->file('transfer_proof');
        $proofName = 'payment_' . $order->id . '_' . time() . '.' . $proofFile->extension();
        $proofFile->move(public_path('uploads/payments'), $proofName);

        Payment::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'payment_method' => $order->payment_method,
            'transfer_proof' => $proofName,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'amount' => $order->grand_total,
            'status' => 'pending',
        ]);

        $order->update(['payment_status' => 'pending']);

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil diupload! Silakan tunggu verifikasi dari admin.');
    }
}

