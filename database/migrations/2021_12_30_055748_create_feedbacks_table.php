<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->tinyInteger('q1_kemudahan_informasi');
            $table->tinyInteger('q2_tampilan_layout');
            $table->tinyInteger('q3_akses_perangkat');
            $table->tinyInteger('q4_kecepatan_akses');
            $table->tinyInteger('q5_navigasi');
            $table->tinyInteger('q6_kelangkapan_informasi');
            $table->tinyInteger('q7_keakuratan_informasi');
            $table->tinyInteger('q8_pengumuman_berita');
            $table->text('ulasan_lain')->nullable();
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
        Schema::dropIfExists('feedbacks');
    }
}
