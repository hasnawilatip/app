<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ujian_onlines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lembaga_id');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->datetime('tanggal_mulai');
            $table->datetime('tanggal_selesai');
            $table->integer('durasi_menit');
            $table->integer('total_soal');
            $table->decimal('nilai_minimum', 5, 2)->default(0);
            $table->enum('status', ['draft', 'aktif', 'selesai', 'ditutup'])->default('draft');
            $table->json('kelas_yang_diizinkan')->nullable();
            $table->boolean('acak_soal')->default(false);
            $table->boolean('tampilkan_hasil_langsung')->default(true);
            $table->text('instruksi')->nullable();
            $table->timestamps();

            $table->foreign('lembaga_id')->references('id')->on('lembaga')->onDelete('cascade');
            $table->index(['lembaga_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ujian_onlines');
    }
};
