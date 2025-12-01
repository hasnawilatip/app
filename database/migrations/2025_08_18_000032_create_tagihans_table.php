<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('periode');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->decimal('jumlah_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tagihan', 12, 2);
            $table->date('tanggal_jatuh_tempo');
            $table->decimal('denda', 10, 2)->default(0);
            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas', 'terlambat'])->default('belum_bayar');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['siswa_id', 'status']);
            $table->index(['periode']);
            $table->index(['tanggal_jatuh_tempo']);
            $table->unique(['siswa_id', 'periode'], 'unique_tagihan_siswa_periode');
        });
    }
    public function down() {
        Schema::dropIfExists('tagihans');
    }
};
