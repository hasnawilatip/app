<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->foreignId('lembaga_id')->nullable()->constrained('lembaga')->onDelete('set null');
            $table->boolean('status')->default(true);
            $table->string('nohp')->nullable();
            $table->timestamps();
            $table->index('email_verified_at');
            $table->index('status');
        });
    }
    public function down() {
        Schema::dropIfExists('users');
    }
};
