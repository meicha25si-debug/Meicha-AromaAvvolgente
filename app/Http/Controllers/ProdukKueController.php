<?php

namespace App\Http\Controllers;

use App\Models\ProdukKue;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProdukKueController extends Controller
{
    public function index(Request $request)
    {
        $query = ProdukKue::with('images');

        // Pencarian berdasarkan nama kue
        if ($request->filled('search')) {
            $query->where('nama_kue', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produkKues = $query->latest()->paginate(10)->withQueryString();

        $kategoris = ProdukKue::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.produk-kue.index', compact('produkKues', 'kategoris'));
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
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produkKue = ProdukKue::create(
        collect($validated)->except('images')->all()
        );

        if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
        $path = $image->store('produk_kue_images', 'public');

        $produkKue->images()->create([
            'path' => $path,
        ]);
      }
    }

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
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $stokSebelumnya = $produkKue->stok;

    $produkKue->update(
        collect($validated)->except('images')->all()
    );

    // Menyimpan foto tambahan
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('produk_kue_images', 'public');

            $produkKue->images()->create([
                'path' => $path,
            ]);
        }
    }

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