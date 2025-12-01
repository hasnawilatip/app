<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('buku_induk', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('lembaga_id');
            $table->string('nomor_induk', 255);
            $table->date('tanggal_masuk');
            $table->string('asal_sekolah', 255)->nullable();
            $table->string('kelas_awal', 20)->nullable();
            $table->string('tahun_ajaran_masuk', 20)->nullable();
            $table->string('nama_ayah', 255)->nullable();
            $table->string('nama_ibu', 255)->nullable();
            $table->string('pekerjaan_ayah', 255)->nullable();
            $table->string('pekerjaan_ibu', 255)->nullable();
            $table->text('alamat_orangtua')->nullable();
            $table->string('phone_orangtua', 20)->nullable();
            $table->string('wali_murid', 255)->nullable();
            $table->string('hubungan_wali', 100)->nullable();
            $table->string('phone_wali', 20)->nullable();
            $table->text('catatan_khusus')->nullable();
            $table->enum('status_siswa', ['aktif', 'lulus', 'mutasi', 'keluar', 'drop_out'])->default('aktif');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('buku_induk');
    }
};
