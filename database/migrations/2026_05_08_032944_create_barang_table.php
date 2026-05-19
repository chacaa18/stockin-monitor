<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('barang', function (Blueprint $table) {
        $table->id();
        $table->string('kode_barcode')->unique();
        $table->string('nama_barang');
        $table->string('kategori');
        $table->string('satuan');
        $table->integer('stok')->default(0);
        $table->timestamps();
    });
}};