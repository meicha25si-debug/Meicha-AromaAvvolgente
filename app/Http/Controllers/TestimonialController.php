<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestimonialController extends Controller
{
    public function create($pesananId)
    {
        $pelanggan = auth()->user()->pelanggan;

        abort_unless($pelanggan, 404);

        $pesanan = $pelanggan->pesanans()
            ->with('testimonial')
            ->findOrFail($pesananId);

        abort_unless($pesanan->status_pesanan === 'selesai', 403);

        if ($pesanan->testimonial) {
            return redirect()
                ->route('pesanan.show', $pesanan->id)
                ->with('info', 'Pesanan ini sudah memiliki testimonial.');
        }

        return view('guest.testimonial-form', compact('pesanan'));
    }

    public function store(Request $request, $pesananId)
    {
        $pelanggan = $request->user()->pelanggan;

        abort_unless($pelanggan, 404);

        $pesanan = $pelanggan->pesanans()->findOrFail($pesananId);

        abort_unless($pesanan->status_pesanan === 'selesai', 403);

        if ($pesanan->testimonial()->exists()) {
            return redirect()
                ->route('pesanan.show', $pesanan->id)
                ->with('info', 'Pesanan ini sudah memiliki testimonial.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Testimonial::create([
            'pesanan_id' => $pesanan->id,
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('pesanan.show', $pesanan->id)
            ->with('success', 'Terima kasih! Testimonial Anda berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function adminIndex()
    {
        $testimonials = Testimonial::with(['pelanggan.user', 'pesanan'])
            ->latest()
            ->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'status' => 'disetujui',
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil disetujui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil dihapus.');
    }
}