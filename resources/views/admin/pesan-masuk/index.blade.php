@extends('layouts.admin.app')

@section('title', 'Pesan & Masukan | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-2 px-0">

    <div class="mb-4">
        <h3 class="mb-1">Pesan & Masukan</h3>
        <p class="text-muted mb-0">
            Aroma Avvolgente - Pesan, Kritik, Saran, dan Keluhan Pelanggan
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="bg-secondary rounded p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanMasuks as $pesanMasuk)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pesanMasuk->nama }}</td>
                            <td>{{ $pesanMasuk->email }}</td>
                            <td>{{ $pesanMasuk->kategori }}</td>
                            <td>{{ $pesanMasuk->created_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                @if ($pesanMasuk->status === 'belum_dibaca')
                                    <span class="badge bg-warning text-dark">Belum Dibaca</span>
                                @elseif ($pesanMasuk->status === 'dibaca')
                                    <span class="badge bg-info">Dibaca</span>
                                @else
                                    <span class="badge bg-success">Ditindaklanjuti</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pesan-masukan.show', $pesanMasuk) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada pesan atau masukan dari pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection