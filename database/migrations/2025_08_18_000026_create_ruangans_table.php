<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('kapasitas')->default(30);
            $table->string('lokasi')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('ruangans');
    }
};
