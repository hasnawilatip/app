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
        Schema::create('absensi_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('siswa_id');
            $table->enum('tipe_notifikasi', ['whatsapp', 'sms', 'email', 'push'])->default('whatsapp');
            $table->string('penerima_nama');
            $table->string('penerima_telepon', 20)->nullable();
            $table->string('penerima_email')->nullable();
            $table->text('pesan');
            $table->enum('status_kirim', ['pending', 'terkirim', 'gagal'])->default('pending');
            $table->timestamp('dikirim_pada')->nullable();
            $table->text('error_message')->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('session_id')->references('id')->on('absensi_sessions')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('siswas')->onDelete('cascade');
            
            // Indexes
            $table->index(['session_id', 'siswa_id']);
            $table->index(['status_kirim', 'created_at']);
            $table->index(['tipe_notifikasi', 'status_kirim']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('absensi_notifications');
    }
};
