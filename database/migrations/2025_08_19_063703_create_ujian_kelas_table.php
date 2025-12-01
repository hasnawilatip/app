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
        Schema::create('ujian_kelas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ujian_online_id');
            $table->unsignedBigInteger('kelas_id');
            $table->timestamps();

            $table->foreign('ujian_online_id')->references('id')->on('ujian_onlines')->onDelete('cascade');
            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->unique(['ujian_online_id', 'kelas_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ujian_kelas');
    }
};
