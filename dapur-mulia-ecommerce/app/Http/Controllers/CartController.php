<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::byUser(auth()->id())->with('product')->get();
        $subtotal = $cartItems->sum(function($item) {
            return $item->subtotal;
        });

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi!']);
            }
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        $cart = Cart::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
            ],
            [
                'quantity' => \DB::raw('quantity + ' . $request->quantity),
            ]
        );

        $cartCount = Cart::byUser(auth()->id())->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk ditambahkan ke keranjang!',
                'cart_count' => $cartCount,
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cartItem = Cart::findOrFail($id);
        $product = Product::findOrFail($cartItem->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi!']);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $subtotal = $cartItem->subtotal;
        $cartTotal = Cart::byUser(auth()->id())->get()->sum(function($item) {
            return $item->subtotal;
        });
        $cartCount = Cart::byUser(auth()->id())->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Jumlah produk diperbarui!',
            'subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            'total' => 'Rp ' . number_format($cartTotal, 0, ',', '.'),
            'cart_count' => $cartCount,
        ]);
    }

    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();

        $cartTotal = Cart::byUser(auth()->id())->get()->sum(function($item) {
            return $item->subtotal;
        });
        $cartCount = Cart::byUser(auth()->id())->sum('quantity');

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk dihapus dari keranjang!',
                'total' => 'Rp ' . number_format($cartTotal, 0, ',', '.'),
                'cart_count' => $cartCount,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang!');
    }

    public function clear()
    {
        Cart::byUser(auth()->id())->delete();

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan!');
    }

    public function count()
    {
        $count = auth()->check() ? Cart::byUser(auth()->id())->sum('quantity') : 0;
        return response()->json(['count' => $count]);
    }
}

