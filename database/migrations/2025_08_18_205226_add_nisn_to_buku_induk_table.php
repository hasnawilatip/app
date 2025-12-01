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
        Schema::table('buku_induk', function (Blueprint $table) {
            $table->string('nisn', 20)->nullable()->after('nomor_induk')->comment('Nomor Induk Siswa Nasional');
            $table->index('nisn');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buku_induk', function (Blueprint $table) {
            $table->dropColumn('nisn');
        });
    }
};
