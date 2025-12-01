<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('jurusan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode_jurusan', 50);
            $table->string('nama_jurusan', 255);
            $table->text('deskripsi')->nullable();
            $table->text('kompetensi_keahlian')->nullable();
            $table->integer('kapasitas_maksimal')->default(30);
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('lembaga_id');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('jurusan');
    }
};
