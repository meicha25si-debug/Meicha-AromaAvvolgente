<?php

namespace App\Http\Controllers;

use App\Models\ProdukKue;
use App\Models\KategoriKue;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ELOQUENT ORM
        $totalProduk = ProdukKue::count();
        $totalKategori = KategoriKue::count();
        $totalUser = User::count();

        $produkTerbaru = ProdukKue::latest()
            ->take(5)
            ->get();

        // QUERY BUILDER
        $totalPelanggan = DB::table('pelanggan')->count();

        // LEFT JOIN: stok menipis dan kategori produk
        $stokMenipis = DB::table('produk_kues')
            ->leftJoin('kategori_kues', function ($join) {
                $join->on(
                    DB::raw('LOWER(TRIM(produk_kues.kategori))'),
                    '=',
                    DB::raw('LOWER(TRIM(kategori_kues.nama_kategori))')
                );
            })
            ->select(
                'produk_kues.id',
                'produk_kues.nama_kue',
                'kategori_kues.nama_kategori as kategori',
                'produk_kues.stok',
                'produk_kues.harga'
            )
            ->where('produk_kues.stok', '<=', 5)
            ->orderBy('produk_kues.stok')
            ->orderBy('produk_kues.nama_kue')
            ->get();

        // INNER JOIN: produk beserta kategorinya
        $produkDenganKategori = DB::table('produk_kues')
            ->join('kategori_kues', function ($join) {
                $join->on(
                    DB::raw('LOWER(TRIM(produk_kues.kategori))'),
                    '=',
                    DB::raw('LOWER(TRIM(kategori_kues.nama_kategori))')
                );
            })
            ->select(
                'produk_kues.id',
                'produk_kues.nama_kue',
                'kategori_kues.nama_kategori',
                'produk_kues.harga',
                'produk_kues.stok'
            )
            ->get();

        // LEFT JOIN: jumlah produk setiap kategori
        $produkPerKategori = DB::table('kategori_kues')
            ->leftJoin('produk_kues', function ($join) {
                $join->on(
                    DB::raw('LOWER(TRIM(kategori_kues.nama_kategori))'),
                    '=',
                    DB::raw('LOWER(TRIM(produk_kues.kategori))')
                );
            })
            ->select(
                'kategori_kues.nama_kategori as kategori',
                DB::raw('COUNT(produk_kues.id) as jumlah_produk')
            )
            ->groupBy(
                'kategori_kues.id',
                'kategori_kues.nama_kategori'
            )
            ->orderBy('kategori_kues.nama_kategori')
            ->get();

        // NESTED WHERE: stok sedikit ATAU harga tinggi
        $produkFilter = DB::table('produk_kues')
            ->leftJoin('kategori_kues', function ($join) {
                $join->on(
                    DB::raw('LOWER(TRIM(produk_kues.kategori))'),
                    '=',
                    DB::raw('LOWER(TRIM(kategori_kues.nama_kategori))')
                );
            })
            ->select(
                'produk_kues.nama_kue',
                'kategori_kues.nama_kategori',
                'produk_kues.harga',
                'produk_kues.stok'
            )
            ->where(function ($query) {
                $query->where('produk_kues.stok', '<=', 5)
                    ->orWhere('produk_kues.harga', '>=', 50000);
            })
            ->orderBy('produk_kues.nama_kue')
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalUser',
            'totalPelanggan',
            'produkTerbaru',
            'stokMenipis',
            'produkPerKategori',
            'produkDenganKategori',
            'produkFilter'
        ));
    }
}