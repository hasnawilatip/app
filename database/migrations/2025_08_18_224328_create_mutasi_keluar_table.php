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
        Schema::create('mutasi_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lembaga_id')->constrained('lembaga')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('sekolah_tujuan');
            $table->string('alamat_sekolah_tujuan')->nullable();
            $table->date('tanggal_mutasi');
            $table->string('kelas_tujuan')->nullable();
            $table->string('alasan_mutasi');
            $table->text('detail_alasan')->nullable();
            $table->string('nomor_surat_mutasi')->nullable();
            $table->string('surat_permohonan')->nullable();
            $table->string('surat_penerimaan')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status_mutasi', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('auto_processed')->default(false);
            $table->timestamps();
            
            $table->index(['lembaga_id', 'status_mutasi']);
            $table->index(['siswa_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mutasi_keluar');
    }
};
