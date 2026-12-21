@extends('layouts.admin.app')

@section('title', 'Detail Pesan | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-2 px-0">

    <div class="mb-4">
        <h3 class="mb-1">Detail Pesan & Masukan</h3>
        <p class="text-muted mb-0">
            Informasi pesan yang dikirim oleh pelanggan.
        </p>
    </div>

    <div class="bg-secondary rounded p-4">

        <div class="mb-3">
            <label class="form-label text-primary">Nama Pelanggan</label>
            <p>{{ $pesanMasuk->nama }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label text-primary">Nomor HP</label>
            <p>{{ $pesanMasuk->phone ?: '-' }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label text-primary">Email</label>
            <p>{{ $pesanMasuk->email }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label text-primary">Kategori</label>
            <p>{{ $pesanMasuk->kategori }}</p>
        </div>

        <div class="mb-4">
            <label class="form-label text-primary">Isi Pesan</label>
            <div class="border rounded p-3">
                {{ $pesanMasuk->pesan }}
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-primary">Tanggal Dikirim</label>
            <p>{{ $pesanMasuk->created_at?->format('d-m-Y H:i') }}</p>
        </div>

        <div class="mb-4">
            <label class="form-label text-primary">Status Pesan</label>
            <p>
                @if ($pesanMasuk->status === 'belum_dibaca')
                    <span class="badge bg-warning text-dark">Belum Dibaca</span>
                @elseif ($pesanMasuk->status === 'dibaca')
                    <span class="badge bg-info">Dibaca</span>
                @else
                    <span class="badge bg-success">Ditindaklanjuti</span>
                @endif
            </p>
        </div>

        <hr>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('admin.pesan-masukan.index') }}"
               class="btn btn-outline-light">
                Kembali
            </a>

            <form action="{{ route('admin.pesan-masukan.destroy', $pesanMasuk) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Hapus Pesan
                </button>
            </form>

        </div>

    </div>
</div>
@endsection