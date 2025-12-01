<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('configurations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id')->nullable();
            $table->string('key', 255);
            $table->text('value')->nullable();
            $table->string('type', 255)->default('string');
            $table->text('description')->nullable();
            $table->boolean('is_system')->default(0);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('configurations');
    }
};
