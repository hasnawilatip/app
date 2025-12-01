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
        Schema::create('hasil_ujians', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ujian_online_id');
            $table->unsignedBigInteger('siswa_id');
            $table->datetime('waktu_mulai');
            $table->datetime('waktu_selesai')->nullable();
            $table->integer('durasi_detik')->nullable();
            $table->decimal('nilai_total', 5, 2)->default(0);
            $table->integer('jumlah_benar')->default(0);
            $table->integer('jumlah_salah')->default(0);
            $table->integer('jumlah_tidak_dijawab')->default(0);
            $table->json('jawaban_siswa')->nullable();
            $table->enum('status', ['sedang_mengerjakan', 'selesai', 'time_out'])->default('sedang_mengerjakan');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('ujian_online_id')->references('id')->on('ujian_onlines')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('siswas')->onDelete('cascade');
            $table->unique(['ujian_online_id', 'siswa_id']);
            $table->index(['ujian_online_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hasil_ujians');
    }
};
