<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihans')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nomor_pembayaran')->unique();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('metode_pembayaran', ['cash', 'transfer', 'kartu_debit', 'kartu_kredit', 'ewallet']);
            $table->string('referensi_pembayaran')->nullable();
            $table->datetime('tanggal_pembayaran');
            $table->text('catatan')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('confirmed');
            $table->timestamps();
            $table->index(['tagihan_id']);
            $table->index(['tanggal_pembayaran']);
        });
    }
    public function down() {
        Schema::dropIfExists('pembayarans');
    }
};
