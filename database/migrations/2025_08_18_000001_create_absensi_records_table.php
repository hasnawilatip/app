<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('absensi_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('absensi_session_id');
            $table->unsignedBigInteger('siswa_id');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('alpha');
            $table->text('keterangan')->nullable();
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('absensi_records');
    }
};
