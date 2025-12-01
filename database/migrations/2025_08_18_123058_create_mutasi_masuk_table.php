<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mutasi_masuk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lembaga_id');
            $table->unsignedBigInteger('siswa_id')->nullable();
            $table->string('nama_siswa');
            $table->string('nisn', 20)->unique();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama', 50);
            $table->string('sekolah_asal');
            $table->text('alamat_sekolah_asal');
            $table->date('tanggal_mutasi');
            $table->unsignedBigInteger('kelas_tujuan_id');
            $table->string('nis_baru', 20)->nullable();
            $table->string('surat_mutasi')->nullable();
            $table->string('rapor_terakhir')->nullable();
            $table->text('alasan_mutasi');
            $table->text('catatan')->nullable();
            $table->enum('status_mutasi', ['menunggu_verifikasi', 'diterima', 'ditolak'])->default('menunggu_verifikasi');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamps();
            
            // Indexes untuk performance
            $table->index(['lembaga_id', 'status_mutasi']);
            $table->index(['tanggal_mutasi']);
            $table->index(['nisn']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mutasi_masuk');
    }
};
