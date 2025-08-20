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
        Schema::create('riwayat_kematian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penduduk')->nullable();
            $table->foreignId('id_admin')->constrained('admins')->onDelete('cascade');
            $table->foreignId('id_kartu_keluarga')->constrained('kartu_keluarga')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('nik')->unique();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['laki_laki','perempuan']);
            $table->enum('status_hubungan', ['kepala_keluarga', 'suami/istri', 'anak', 'lainnya']);
            $table->string('agama');
            $table->string('pendidikan');
            $table->string('pekerjaan');
            $table->string('nama_lengkap_ayah');
            $table->string('nama_lengkap_ibu');
            $table->date('tanggal_meninggal');
            $table->string('tempat_meninggal')->nullable();
            $table->string('penyebab_kematian')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kematian');
    }
};
