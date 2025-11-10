<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cutis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mahasiswa');
            $table->string('nim_mahasiswa');
            $table->string('fakultas');
            $table->string('jurusan');
            $table->string('semester');
            $table->foreignId('prodi_id');
            $table->string('tahun_akademik');
            $table->string('alamat_sekarang');
            $table->string('alasan_cuti');
            $table->string('terhitung_mulai_semester');
            $table->string('sks_yang_diperoleh_saat_ini');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cutis');
    }
}
