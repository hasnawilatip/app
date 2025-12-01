<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('gate_attendance_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('user_type', ['guru', 'siswa', 'staf']);
            $table->unsignedBigInteger('user_reference_id')->nullable();
            $table->enum('scan_type', ['masuk', 'keluar']);
            $table->timestamp('scan_time')->useCurrent()->useCurrentOnUpdate();
            $table->enum('status', ['tepat_waktu', 'terlambat', 'pulang_awal', 'normal'])->default('normal');
            $table->string('lokasi_gate', 255)->default('Gerbang Utama');
            $table->text('device_info')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('foto_scan', 255)->nullable();
            $table->boolean('is_valid')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('gate_attendance_records');
    }
};
