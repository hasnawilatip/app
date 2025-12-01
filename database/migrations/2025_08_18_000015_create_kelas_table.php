<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('kelas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id');
            $table->string('nama_kelas', 255);
            $table->string('tingkat_kelas', 10);
            $table->unsignedBigInteger('jurusan_id')->nullable();
            $table->unsignedBigInteger('wali_kelas_id')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('kelas');
    }
};
