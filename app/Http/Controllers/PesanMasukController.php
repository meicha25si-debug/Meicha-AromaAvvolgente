<?php

namespace App\Http\Controllers;

use App\Models\PesanMasuk;
use Illuminate\Http\Request;

class PesanMasukController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:200',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'kategori' => 'required|in:Pertanyaan,Kritik,Saran,Keluhan',
            'pesan' => 'required|string|max:5000',
        ]);

        PesanMasuk::create($validated + ['subjek' => '']);

        return redirect()->to(url('/').'#contact')
            ->with('success', 'Pesan Anda berhasil dikirim. Terima kasih atas masukan Anda!');
    }

    public function index()
    {
        $pesanMasuks = PesanMasuk::latest()->get();

        return view('admin.pesan-masuk.index', compact('pesanMasuks'));
    }

    public function show(PesanMasuk $pesanMasuk)
    {
        if ($pesanMasuk->status === 'belum_dibaca') {
            $pesanMasuk->update(['status' => 'dibaca']);
        }

        return view('admin.pesan-masuk.show', compact('pesanMasuk'));
    }

    public function destroy(PesanMasuk $pesanMasuk)
    {
        $pesanMasuk->delete();

        return redirect()->route('admin.pesan-masukan.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}