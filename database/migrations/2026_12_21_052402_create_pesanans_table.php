
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pesanan')->unique();

            $table->unsignedInteger('pelanggan_id');

            $table->enum('jenis_pesanan', [
                'dine_in',
                'take_away',
            ]);

            $table->enum('metode_pembayaran', [
                'cash',
                'qris',
            ]);

            $table->decimal('total_harga', 12, 2);

            $table->enum('status_pesanan', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan',
            ])->default('menunggu');

            $table->enum('status_pembayaran', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'dibayar',
                'gagal',
            ])->default('belum_dibayar');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('pelanggan_id')
                ->references('pelanggan_id')
                ->on('pelanggan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
