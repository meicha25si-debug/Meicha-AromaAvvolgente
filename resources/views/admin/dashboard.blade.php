@extends('layouts.admin.app')

@section('title', 'Dashboard | Aroma Avvolgente')

@section('content')

<style>
    .dashboard-card {
        background: #191c24;
        border-radius: 8px;
        padding: 20px;
        min-height: 110px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .dashboard-card p {
        color: #858b9e;
        margin: 0;
    }

    .dashboard-card h3 {
        color: white;
        margin-top: 8px;
        font-size: 24px;
    }

    .dashboard-icon {
        color: #eb1616;
        font-size: 35px;
    }

    .dashboard-panel {
        background: #191c24;
        border-radius: 8px;
        padding: 22px;
        margin-bottom: 20px;
        height: 100%;
    }

    .dashboard-panel h5 {
        color: white;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .dashboard-table {
        width: 100%;
        color: #858b9e;
        border-collapse: collapse;
    }

    .dashboard-table th {
        color: white;
        border-bottom: 1px solid #343a40;
        padding: 12px 8px;
    }

    .dashboard-table td {
        padding: 12px 8px;
        border-bottom: 1px solid #343a40;
    }

    .dashboard-badge {
        background: #eb1616;
        color: white;
        padding: 4px 9px;
        border-radius: 4px;
    }
</style>

<div class="container-fluid pt-2">

    {{-- EMPAT KARTU STATISTIK --}}
    <div class="row">

        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div>
                    <p>Total Produk</p>
                    <h3>{{ $totalProduk }}</h3>
                </div>
                <i class="fa fa-chart-bar dashboard-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div>
                    <p>Total Kategori</p>
                    <h3>{{ $totalKategori }}</h3>
                </div>
                <i class="fa fa-list dashboard-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div>
                    <p>Total Pelanggan</p>
                    <h3>{{ $totalPelanggan }}</h3>
                </div>
                <i class="fa fa-users dashboard-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div>
                    <p>Total User</p>
                    <h3>{{ $totalUser }}</h3>
                </div>
                <i class="fa fa-user dashboard-icon"></i>
            </div>
        </div>

    </div>

    {{-- PERINGATAN STOK DAN JUMLAH PRODUK PER KATEGORI --}}
    <div class="row">

        <div class="col-lg-6">
            <div class="dashboard-panel">
                <h5>
                    Peringatan Stok Menipis
                    <a href="{{ route('produk-kue.index') }}"
                       class="btn btn-sm btn-danger float-end">
                        Lihat Produk
                    </a>
                </h5>

                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Nama Kue</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stokMenipis as $produk)
                                <tr>
                                    <td>{{ $produk->nama_kue }}</td>
                                    <td>{{ $produk->kategori ?? '-' }}</td>
                                    <td>
                                        <span class="dashboard-badge">
                                            {{ $produk->stok }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Belum ada produk dengan stok menipis
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-panel">
                <h5>Jumlah Produk per Kategori</h5>

                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah Produk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produkPerKategori as $kategori)
                                <tr>
                                    <td>{{ $kategori->kategori }}</td>
                                    <td>{{ $kategori->jumlah_produk }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        Belum ada data kategori
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- LIMA PRODUK TERBARU --}}
    <div class="row">
        <div class="col-12">
            <div class="dashboard-panel">
                <h5>
                    Lima Produk Terbaru
                    <a href="{{ route('produk-kue.create') }}"
                       class="btn btn-sm btn-danger float-end">
                        Tambah Produk
                    </a>
                </h5>

                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Nama Kue</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Tanggal Ditambahkan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produkTerbaru as $produk)
                                <tr>
                                    <td>{{ $produk->nama_kue }}</td>
                                    <td>{{ $produk->kategori }}</td>
                                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td>{{ $produk->stok }}</td>
                                    <td>{{ $produk->created_at ? $produk->created_at->format('d-m-Y H:i') : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada produk yang ditambahkan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
