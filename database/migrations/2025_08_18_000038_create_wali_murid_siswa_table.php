<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('wali_murid_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wali_murid_id')->constrained('wali_murids')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('hubungan');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('wali_murid_siswa');
    }
};
