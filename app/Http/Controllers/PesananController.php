<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ProdukKue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan halaman checkout
    public function create(Request $request)
    {
        $cart = $request->user()
            ->cart()
            ->with('items.produkKue')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        return view('guest.checkout', compact('cart'));
    }

    // Memproses pesanan pelanggan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_pesanan' => [
                'required',
                Rule::in(['dine_in', 'take_away', 'delivery']),
            ],
            'alamat_pengiriman' => [
                'required_if:jenis_pesanan,delivery',
                'nullable',
                'string',
                'max:2000',
            ],
            'latitude' => [
                'required_if:jenis_pesanan,delivery',
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required_if:jenis_pesanan,delivery',
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'metode_pembayaran' => [
                'required',
                Rule::in(['cash', 'qris']),
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pelanggan = $request->user()->pelanggan;

        if (!$pelanggan) {
            return back()->with(
                'error',
                'Profil pelanggan tidak ditemukan. Silakan hubungi admin.'
            );
        }

        $pesanan = DB::transaction(function () use ($request, $validated, $pelanggan) {

            $cart = $request->user()
                ->cart()
                ->with('items')
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            $totalHarga = 0;
            $detailProduk = [];

            foreach ($cart->items as $item) {
                $produk = ProdukKue::whereKey($item->produk_kue_id)
                    ->lockForUpdate()
                    ->first();

                if (!$produk) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk sudah tidak tersedia.',
                    ]);
                }

                if ($item->quantity > $produk->stok) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . $produk->nama_kue .
                            ' tidak mencukupi. Silakan perbarui keranjang.',
                    ]);
                }

                $subtotal = $produk->harga * $item->quantity;
                $totalHarga += $subtotal;

                $detailProduk[] = [
                    'produk' => $produk,
                    'jumlah' => $item->quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $pesanan = Pesanan::create([
                'kode_pesanan' => 'AV-' . now()->format('Ymd') .
                    '-' . Str::upper(Str::random(6)),
                'pelanggan_id' => $pelanggan->pelanggan_id,
                'jenis_pesanan' => $validated['jenis_pesanan'],
                'alamat_pengiriman' => $validated['jenis_pesanan'] === 'delivery'
                    ? $validated['alamat_pengiriman']
                    : null,
                'latitude' => $validated['jenis_pesanan'] === 'delivery'
                    ? $validated['latitude']
                    : null,
                'longitude' => $validated['jenis_pesanan'] === 'delivery'
                    ? $validated['longitude']
                    : null,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'total_harga' => $totalHarga,
                'status_pesanan' => 'menunggu',
                'status_pembayaran' => $validated['metode_pembayaran'] === 'qris'
                    ? 'menunggu_verifikasi'
                    : 'belum_dibayar',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($detailProduk as $detail) {
                $produk = $detail['produk'];

                $pesanan->detailPesanans()->create([
                    'produk_kue_id' => $produk->id,
                    'nama_kue' => $produk->nama_kue,
                    'harga_satuan' => $produk->harga,
                    'jumlah' => $detail['jumlah'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $produk->decrement('stok', $detail['jumlah']);
            }

            $cart->items()->delete();

            return $pesanan;
        });

        return redirect()
            ->route('pesanan.show', $pesanan->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan konfirmasi pesanan
    public function show(Request $request, $id)
    {
        $pelanggan = $request->user()->pelanggan;

        abort_unless($pelanggan, 404);

        $pesanan = $pelanggan->pesanans()
            ->with('detailPesanans')
            ->findOrFail($id);

        return view('guest.pesanan-detail', compact('pesanan'));
    }

    // Menampilkan riwayat pesanan pelanggan
    public function index(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;

        abort_unless($pelanggan, 404);

        $pesanans = $pelanggan->pesanans()
            ->with('detailPesanans')
            ->latest()
            ->get();

        return view('guest.pesanan-riwayat', compact('pesanans'));
    }
}
