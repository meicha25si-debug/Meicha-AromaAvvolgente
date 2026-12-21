<?php

namespace App\Http\Controllers;

use App\Models\ProdukKue;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan keranjang pelanggan
    public function index(Request $request)
    {
        $cart = $request->user()
            ->cart()
            ->with('items.produkKue.images')
            ->first();

        return view('guest.cart', compact('cart'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_kue_id' => ['required', 'exists:produk_kues,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = $validated['quantity'] ?? 1;

        $produkKue = ProdukKue::findOrFail($validated['produk_kue_id']);

        if ($produkKue->stok < 1) {
            return back()->with('error', 'Maaf, produk sedang habis.');
        }

        $cart = $request->user()->cart()->firstOrCreate([]);

        $cartItem = $cart->items()
            ->where('produk_kue_id', $produkKue->id)
            ->first();

        $jumlahBaru = $quantity + ($cartItem?->quantity ?? 0);

        if ($jumlahBaru > $produkKue->stok) {
            return back()->with(
                'error',
                'Jumlah pesanan melebihi stok yang tersedia.'
            );
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $jumlahBaru]);
        } else {
            $cart->items()->create([
                'produk_kue_id' => $produkKue->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk dalam keranjang
    public function update(Request $request, $cartItemId)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->user()->cart;

        if (!$cart) {
            abort(404);
        }

        $cartItem = $cart->items()->findOrFail($cartItemId);

        $produkKue = $cartItem->produkKue;

        if ($validated['quantity'] > $produkKue->stok) {
            return back()->with(
                'error',
                'Jumlah pesanan melebihi stok yang tersedia.'
            );
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy(Request $request, $cartItemId)
    {
        $cart = $request->user()->cart;

        if (!$cart) {
            abort(404);
        }

        $cartItem = $cart->items()->findOrFail($cartItemId);
        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}