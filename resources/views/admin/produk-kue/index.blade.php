@extends('layouts.admin.app')

@section('title', 'Data Produk Kue | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0">Data Produk Kue</h4>
            <a href="{{ route('produk-kue.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>Tambah Produk Kue
            </a>
        </div>

        <form action="{{ route('produk-kue.index') }}" method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama produk kue..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori }}"
                                {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('produk-kue.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="mb-3 text-muted">
            Menampilkan {{ $produkKues->count() }} dari {{ $produkKues->total() }} produk.
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
        <tr>
        <th>No.</th>
        <th>Foto Produk</th>
        <th>Nama Kue</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
         </tr>
             </thead>

                <tbody>
                    @forelse ($produkKues as $produkKue)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
        <td>
    <div class="d-flex flex-wrap gap-2">
        @forelse ($produkKue->images as $image)
            <img src="{{ asset('storage/' . $image->path) }}"
                 alt="{{ $produkKue->nama_kue }}"
                 width="65" height="65"
                 style="object-fit: cover; border-radius: 8px;">
        @empty
            <span class="text-muted">Belum ada foto</span>
        @endforelse
    </div>
</td>

                        <td>{{ $produkKue->nama_kue }}</td>
                        <td>{{ $produkKue->kategori }}</td>
                        <td>Rp {{ number_format($produkKue->harga, 0, ',', '.') }}</td>
                        <td>{{ $produkKue->stok }}</td>
                        <td>
                            <a href="{{ route('produk-kue.edit', $produkKue->id) }}"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('produk-kue.destroy', $produkKue->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk kue ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data produk kue.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $produkKues->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection