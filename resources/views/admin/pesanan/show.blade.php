@extends('layouts.admin.app')

@section('title', 'Detail Pesanan | Aroma Avvolgente')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush
@section('content')
<div class="container-fluid pt-2 px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Detail Pesanan</h3>
            <p class="text-muted mb-0">
                Kode Pesanan: {{ $pesanan->kode_pesanan }}
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}"
           class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row g-4">

        <div class="col-lg-6">
            <div class="bg-secondary rounded p-4 h-100">
                <h5 class="mb-3">Informasi Pelanggan</h5>

                <p>
                    <strong>Nama:</strong>
                    {{ $pesanan->pelanggan?->first_name ?? 'Pelanggan' }}
                    {{ $pesanan->pelanggan?->last_name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $pesanan->pelanggan?->email ?? '-' }}
                </p>

                <p>
                    <strong>Telepon:</strong>
                    {{ $pesanan->pelanggan?->phone ?? '-' }}
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="bg-secondary rounded p-4 h-100">
                <h5 class="mb-3">Informasi Pesanan</h5>

                <p>
                    <strong>Tanggal:</strong>
                    {{ $pesanan->created_at?->format('d-m-Y H:i') }}
                </p>

                <p>
                    <strong>Jenis Pesanan:</strong>
                    @if($pesanan->jenis_pesanan === 'dine_in')
                        Makan di Tempat
                    @elseif($pesanan->jenis_pesanan === 'take_away')
                        Dibawa Pulang
                    @elseif($pesanan->jenis_pesanan === 'delivery')
                        Diantar ke Alamat
                    @endif
                </p>

                @if($pesanan->jenis_pesanan === 'delivery')
                    <p>
                        <strong>Alamat Pengiriman:</strong><br>
                        {{ $pesanan->alamat_pengiriman ?: 'Alamat belum tersedia.' }}
                    </p>

                    @if($pesanan->latitude !== null && $pesanan->longitude !== null)
                        <p class="mb-2"><strong>Titik Lokasi Pengiriman:</strong></p>
                        <div id="delivery-map-admin"
                             style="height: 320px; width: 100%; border-radius: 8px; z-index: 1;">
                        </div>
                        <small class="text-muted">
                            Lokasi yang dipilih pelanggan saat checkout.
                        </small>
                    @endif
                @endif

                <p>
                    <strong>Metode Pembayaran:</strong>
                    {{ strtoupper($pesanan->metode_pembayaran) }}
                </p>

                <p>
                    <strong>Status Pesanan:</strong>
                    {{ ucfirst($pesanan->status_pesanan) }}
                </p>

                <p>
                    <strong>Status Pembayaran:</strong>
                    {{ ucfirst(str_replace('_', ' ', $pesanan->status_pembayaran)) }}
                </p>

                <p class="mb-0">
                    <strong>Catatan:</strong>
                    {{ $pesanan->catatan ?: '-' }}
                </p>
            </div>
        </div>

        <div class="col-12">
            <div class="bg-secondary rounded p-4">
                <h5 class="mb-3">Ubah Status Pesanan</h5>

                <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="status_pesanan" class="form-label">
                                Status Pesanan
                            </label>

                            <select name="status_pesanan" id="status_pesanan"
                                    class="form-select bg-dark border-0 text-white" required>
                                <option value="menunggu" {{ $pesanan->status_pesanan === 'menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="diproses" {{ $pesanan->status_pesanan === 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>
                                <option value="selesai" {{ $pesanan->status_pesanan === 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="dibatalkan" {{ $pesanan->status_pesanan === 'dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status_pembayaran" class="form-label">
                                Status Pembayaran
                            </label>

                            <select name="status_pembayaran" id="status_pembayaran"
                                    class="form-select bg-dark border-0 text-white" required>
                                <option value="belum_dibayar" {{ $pesanan->status_pembayaran === 'belum_dibayar' ? 'selected' : '' }}>
                                    Belum Dibayar
                                </option>
                                <option value="menunggu_verifikasi" {{ $pesanan->status_pembayaran === 'menunggu_verifikasi' ? 'selected' : '' }}>
                                    Menunggu Verifikasi
                                </option>
                                <option value="dibayar" {{ $pesanan->status_pembayaran === 'dibayar' ? 'selected' : '' }}>
                                    Dibayar
                                </option>
                                <option value="gagal" {{ $pesanan->status_pembayaran === 'gagal' ? 'selected' : '' }}>
                                    Gagal
                                </option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12">
            <div class="bg-secondary rounded p-4">
                <h5 class="mb-3">Produk yang Dipesan</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kue</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pesanan->detailPesanans as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->nama_kue }}</td>
                                    <td>
                                        Rp{{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $detail->jumlah }}</td>
                                    <td>
                                        Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Tidak ada detail produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">
                                    Total Pesanan
                                </th>
                                <th>
                                    Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
@if($pesanan->latitude !== null && $pesanan->longitude !== null)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = @json((float) $pesanan->latitude);
            const lng = @json((float) $pesanan->longitude);

            const map = L.map('delivery-map-admin').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map);
        });
    </script>
@endif
@endpush
@endsection
