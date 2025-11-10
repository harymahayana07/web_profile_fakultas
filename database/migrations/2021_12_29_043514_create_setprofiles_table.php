<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetprofilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setprofiles', function (Blueprint $table) {
            $table->id();
            $table->string('deskripsi_1');
            $table->string('deskripsi_2');
            $table->string('deskripsi_3');
            $table->text('deskripsi_pertama')->nullable();
            $table->text('deskripsi_opsional')->nullable();
            $table->text('deskripsi_ringkasan')->nullable();
            $table->string('image_tentangkami')->nullable();
            $table->string('email')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_telp')->nullable();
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
        Schema::dropIfExists('setprofiles');
    }
}
