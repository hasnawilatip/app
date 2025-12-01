<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('nama_prestasi');
            $table->string('tingkat')->nullable();
            $table->year('tahun')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('prestasis');
    }
};
