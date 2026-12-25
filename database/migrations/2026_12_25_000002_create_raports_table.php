<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->unsignedInteger('periode_ke')->default(1);
            $table->string('nama_santri')->nullable();
            $table->string('program_metode')->default('Tahsin & Tahfidz · Ummi');
            $table->string('nama_pengajar')->nullable();
            $table->string('periode_label'); // Contoh: "Januari – Maret 2027"
            $table->date('tanggal_mulai_periode')->nullable();
            $table->date('tanggal_selesai_periode')->nullable();
            $table->string('capaian_awal')->nullable(); // Contoh: "Jilid 3 halaman 12"
            $table->string('capaian_akhir')->nullable(); // Contoh: "Jilid 4 halaman 20"
            $table->unsignedTinyInteger('nilai_makharijul_huruf');
            $table->unsignedTinyInteger('nilai_adab');
            $table->unsignedTinyInteger('nilai_kelancaran');
            $table->text('catatan_pengajar')->nullable();
            $table->string('kota')->default('Malang');
            $table->date('tanggal_raport');
            $table->string('nama_pengasuh')->default('Ustad Yusufa Ichlasul Amal, Lc.');
            $table->string('jabatan_pengasuh')->default('Pengasuh TDR');
            $table->timestamps();

            $table->unique(['kelas_id', 'periode_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raports');
    }
};
