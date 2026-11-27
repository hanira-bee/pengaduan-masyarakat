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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('pengguna_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('judul_pengaduan');
            $table->date('tgl_lapor');
            $table->enum('status_laporan', ['Diterima', 'Proses', 'Selesai', 'Ditolak'])->default('Diterima');
            $table->string('lokasi');
            $table->enum('kategori', ['Laka Lantas', 'Fasilitas Rusak/Tidak Berfungsi', 'Lainnya']);
            $table->text('deskripsi');
            $table->string('lampiran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
