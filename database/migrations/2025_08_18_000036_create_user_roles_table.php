<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['super_admin', 'admin', 'kepala_sekolah', 'guru', 'operator', 'siswa', 'wali_murid']);
            $table->foreignId('lembaga_id')->nullable()->constrained('lembaga')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'role', 'lembaga_id']);
        });
    }
    public function down() {
        Schema::dropIfExists('user_roles');
    }
};
