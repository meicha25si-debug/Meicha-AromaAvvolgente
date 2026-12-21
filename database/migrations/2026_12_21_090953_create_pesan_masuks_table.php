<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 200);
            $table->string('phone', 20)->nullable();
            $table->string('email');
            $table->string('kategori', 50);
            $table->string('subjek', 150);
            $table->text('pesan');
            $table->string('status')->default('belum_dibaca');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_masuks');
    }
};