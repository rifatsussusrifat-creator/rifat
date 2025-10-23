<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('namaproduk');
            $table->string('hargaproduk');
            $table->string('qty');        
            $table->string('jumlahproduk');
            $table->string('foto_produk')->nullable();

            // relasi dan nama kategori
            $table->unsignedBigInteger('kategori_id');
            $table->string('nama_kategori'); // disalin dari tabel kategoriproduks

            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori_produks')
                  ->onDelete('cascade');

            // timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
