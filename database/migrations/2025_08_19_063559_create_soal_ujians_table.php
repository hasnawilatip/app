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
        Schema::create('soal_ujians', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ujian_online_id');
            $table->text('pertanyaan');
            $table->enum('tipe_soal', ['pilihan_ganda', 'essay', 'benar_salah', 'isian_singkat'])->default('pilihan_ganda');
            $table->json('pilihan_jawaban')->nullable();
            $table->text('jawaban_benar');
            $table->text('penjelasan')->nullable();
            $table->decimal('bobot_nilai', 5, 2)->default(1.00);
            $table->integer('urutan')->default(1);
            $table->string('gambar')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('ujian_online_id')->references('id')->on('ujian_onlines')->onDelete('cascade');
            $table->index(['ujian_online_id', 'status', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('soal_ujians');
    }
};
