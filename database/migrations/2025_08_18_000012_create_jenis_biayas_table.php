<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('jenis_biayas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lembaga_id');
            $table->string('nama', 255);
            $table->string('kode', 20);
            $table->text('deskripsi')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('nominal', 12, 2)->default(0.00);
            $table->enum('periode', ['bulanan', 'semester', 'tahunan', 'sekali']);
            $table->enum('wajib', ['ya', 'tidak'])->default('ya');
            $table->boolean('status')->default(1);
            $table->string('created_by', 255)->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('jenis_biayas');
    }
};
