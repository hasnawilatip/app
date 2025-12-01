<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('error_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('lembaga_id')->nullable();
            $table->string('level', 255);
            $table->text('message');
            $table->text('context')->nullable();
            $table->string('file', 255)->nullable();
            $table->integer('line')->nullable();
            $table->text('trace')->nullable();
            $table->string('url', 255)->nullable();
            $table->string('method', 255)->nullable();
            $table->string('ip', 255)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->boolean('is_resolved')->default(0);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('error_logs');
    }
};
