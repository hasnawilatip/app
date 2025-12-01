<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('jenjang', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode', 10);
            $table->string('nama', 255);
            $table->text('deskripsi')->nullable();
            $table->integer('lama_studi')->default(3);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('jenjang');
    }
};
