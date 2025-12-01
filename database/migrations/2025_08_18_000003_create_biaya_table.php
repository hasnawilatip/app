<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('biaya', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id');
            $table->unsignedBigInteger('jenis_biaya_id');
            $table->unsignedBigInteger('tahun_ajaran_id');
            $table->string('tingkat_kelas', 255)->nullable();
            $table->decimal('nominal', 12, 2);
            $table->date('tanggal_berlaku');
            $table->date('tanggal_berakhir')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('biaya');
    }
};
