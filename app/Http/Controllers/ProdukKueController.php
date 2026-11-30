<?php

namespace App\Http\Controllers;

use App\Models\ProdukKue;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProdukKueController extends Controller
{
    public function index()
    {
        $produkKues = ProdukKue::latest()->get();

        return view('admin.produk-kue.index', compact('produkKues'));
    }

    public function create()
    {
        return view('admin.produk-kue.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kue' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $produkKue = ProdukKue::create($validated);

        if ($produkKue->stok <= 5) {
            $this->sendLowStockNotification($produkKue);
        }

        return redirect()
            ->route('produk-kue.index')
            ->with('success', 'Produk kue berhasil ditambahkan!');
    }

    public function edit(ProdukKue $produkKue)
    {
        return view('admin.produk-kue.edit', compact('produkKue'));
    }

    public function update(Request $request, ProdukKue $produkKue)
    {
        $validated = $request->validate([
            'nama_kue' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $stokSebelumnya = $produkKue->stok;

        $produkKue->update($validated);

        if ($stokSebelumnya > 5 && $produkKue->stok <= 5) {
            $this->sendLowStockNotification($produkKue);
        }

        return redirect()
            ->route('produk-kue.index')
            ->with('success', 'Produk kue berhasil diperbarui!');
    }

    public function destroy(ProdukKue $produkKue)
    {
        $produkKue->delete();

        return redirect()
            ->route('produk-kue.index')
            ->with('success', 'Produk kue berhasil dihapus!');
    }

    private function sendLowStockNotification(ProdukKue $produkKue): void
    {
        $admins = User::where('role', 'Super Admin')->get();

        foreach ($admins as $admin) {
            try {
                $admin->notify(new LowStockNotification($produkKue));
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notifikasi stok menipis', [
                    'produk_id' => $produkKue->id,
                    'admin_id' => $admin->id,
                    'message' => $e->getMessage(),
                ]);
            }
        }
    }
}