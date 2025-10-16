<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJawabanSiswaTable extends Migration
{
    public function up()
    {
        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('soal_id'); // wajib ada
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('soal_detail_id')->constrained('soal_detail')->onDelete('cascade');
            $table->string('jawaban', 1);
            $table->boolean('is_benar');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jawaban_siswa');
    }
}
