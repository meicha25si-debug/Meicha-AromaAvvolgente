@extends('layouts.admin.app')

@section('title', 'Manajemen Pesanan | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-2 px-0">

    <div class="mb-4">
        <h3 class="mb-1">Manajemen Pesanan</h3>
        <p class="text-muted mb-0">
            Aroma Avvolgente - Daftar Pesanan Pelanggan
        </p>
    </div>

    <div class="bg-secondary rounded p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Jenis Pesanan</th>
                        <th>Metode Pembayaran</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pesanan->kode_pesanan }}</td>
                            <td>
                                {{ $pesanan->pelanggan?->first_name ?? 'Pelanggan' }}
                                {{ $pesanan->pelanggan?->last_name }}
                            </td>
                            <td>{{ $pesanan->created_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                @if($pesanan->jenis_pesanan === 'dine_in')
                                    Makan di Tempat
                                @elseif($pesanan->jenis_pesanan === 'take_away')
                                    Dibawa Pulang
                                @elseif($pesanan->jenis_pesanan === 'delivery')
                                    Diantar ke Alamat
                                @endif
                            </td>
                            <td>{{ strtoupper($pesanan->metode_pembayaran) }}</td>
                            <td>Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($pesanan->status_pesanan) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $pesanan->status_pembayaran)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">
                                Belum ada pesanan pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
