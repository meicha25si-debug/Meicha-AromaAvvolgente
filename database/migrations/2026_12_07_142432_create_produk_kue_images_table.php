<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_kue_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_kue_id')
                  ->constrained('produk_kues')
                  ->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_kue_images');
    }
};
