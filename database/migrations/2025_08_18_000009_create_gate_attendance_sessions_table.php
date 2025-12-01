<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('gate_attendance_sessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id');
            $table->date('session_date');
            $table->enum('session_type', ['masuk_guru', 'masuk_siswa', 'pulang_guru', 'pulang_siswa']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->time('batas_terlambat')->nullable();
            $table->string('qr_code', 255);
            $table->enum('status', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->string('lokasi_gate', 255)->default('Gerbang Utama');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('gate_attendance_sessions');
    }
};
