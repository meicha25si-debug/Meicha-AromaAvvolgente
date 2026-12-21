@extends('layouts.admin.app')

@section('title', 'Manajemen Testimonial | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-2 px-0">

    <div class="mb-4">
        <h3 class="mb-1">Manajemen Testimonial</h3>
        <p class="text-muted mb-0">
            Kelola penilaian dan ulasan pelanggan Aroma Avvolgente.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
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
                        <th>Kode Pesanan</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ trim(($testimonial->pelanggan->first_name ?? '') . ' ' . ($testimonial->pelanggan->last_name ?? '')) ?: ($testimonial->pelanggan->user->name ?? 'Pelanggan') }}
                            </td>

                            <td>
                                {{ $testimonial->pesanan->kode_pesanan ?? '-' }}
                            </td>

                            <td>
                                <span class="text-warning">
                                    {{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}
                                </span>
                                <small>({{ $testimonial->rating }}/5)</small>
                            </td>

                            <td style="min-width: 200px; max-width: 300px; white-space: normal;">
                                {{ $testimonial->ulasan }}
                            </td>

                            <td>
                                {{ $testimonial->created_at?->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                @if ($testimonial->status === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif ($testimonial->status === 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @if ($testimonial->status !== 'disetujui')
                                        <form action="{{ route('admin.testimonials.approve', $testimonial) }}"
                                              method="POST"
                                              onsubmit="return confirm('Setujui testimonial ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus testimonial ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada testimonial dari pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection