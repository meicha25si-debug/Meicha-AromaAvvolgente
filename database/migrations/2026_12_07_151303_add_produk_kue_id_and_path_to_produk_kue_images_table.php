<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_kue_images', function (Blueprint $table) {
            $table->foreignId('produk_kue_id')
                  ->constrained('produk_kues')
                  ->cascadeOnDelete();

            $table->string('path');
        });
    }

    public function down(): void
    {
        Schema::table('produk_kue_images', function (Blueprint $table) {
            $table->dropConstrainedForeignId('produk_kue_id');
            $table->dropColumn('path');
        });
    }
};
