@extends('layouts.admin.app')

@section('title', 'Data Pelanggan | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-2 px-0">
    <div class="mb-4">
        <h3>Data Pelanggan</h3>
        <p class="text-muted mb-0">
            Aroma Avvolgente - Manajemen Pelanggan
        </p>
    </div>

    <div class="bg-secondary rounded p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Terakhir Dipesan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelanggans as $pelanggan)
                        @php
                            $pesananTerakhir = $pelanggan->pesanans->first();
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ trim($pelanggan->first_name . ' ' . $pelanggan->last_name) }}
                            </td>

                            <td>{{ $pelanggan->email }}</td>

                            <td>{{ $pelanggan->phone ?: '-' }}</td>

                            <td>
                                {{ $pesananTerakhir ? $pesananTerakhir->detailPesanans->sum('jumlah') . ' kue' : 'Belum pernah memesan' }}
                            </td>

                            <td>
                                {{ $pesananTerakhir
                                    ? $pesananTerakhir->created_at->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td class="text-nowrap">
                                <a href="{{ route('pelanggan.edit', $pelanggan) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $pelanggan) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection