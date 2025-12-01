<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('absensi_sessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id');
            $table->unsignedBigInteger('kelas_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai')->nullable();
            $table->enum('status', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->string('qr_code', 255)->nullable();
            $table->unsignedBigInteger('guru_id');
            $table->string('mata_pelajaran', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('absensi_sessions');
    }
};
