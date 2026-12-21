<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan.user', 'detailPesanans'])
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan.user', 'detailPesanans']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status_pesanan' => [
                'required',
                Rule::in(['menunggu', 'diproses', 'selesai', 'dibatalkan']),
            ],
            'status_pembayaran' => [
                'required',
                Rule::in(['belum_dibayar', 'menunggu_verifikasi', 'dibayar', 'gagal']),
            ],
        ]);

        $pesanan->update($validated);

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}