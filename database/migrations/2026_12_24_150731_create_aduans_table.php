<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->string('nama_warga');
            $table->string('no_hp');
            $table->string('kecamatan'); // Kuta, Kuta Selatan, Mengwi, dll.
            $table->string('desa');
            $table->string('kategori');  // Infrastruktur, Kesehatan, dll.
            $table->string('opd_tujuan');
            $table->text('uraian');
            $table->string('foto_bukti')->nullable();
            $table->enum('status', ['Diterima', 'Diverifikasi', 'Diproses', 'Selesai'])->default('Diterima');
            $table->string('bukti_selesai')->nullable(); // Wajib untuk Proof-of-Work
            $table->text('catatan_opd')->nullable();
            $table->timestamp('sla_deadline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aduans');
    }
};