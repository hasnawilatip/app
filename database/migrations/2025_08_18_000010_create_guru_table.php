<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('guru', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nip', 20)->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lembaga_id');
            $table->string('nama', 255);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 255);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('phone', 15);
            $table->string('email', 255)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('pendidikan_terakhir', 255)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->enum('status_kepegawaian', ['PNS', 'Honorer', 'Kontrak', 'Tetap'])->default('Honorer');
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('mata_pelajaran_id')->nullable();
            $table->string('nuptk', 16)->nullable();
            $table->string('jabatan', 255)->nullable();
            $table->date('tanggal_mulai_tugas')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('guru');
    }
};
