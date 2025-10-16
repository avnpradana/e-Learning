<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUjianSoalTable extends Migration
{
    public function up()
    {
        Schema::create('ujian_soal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('mapel_id'); // relasi ke kelas
            $table->string('judul_soal');
            $table->integer('waktu_ujian'); // dalam menit
            $table->timestamps();

            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->foreign('mapel_id')->references('id')->on('kelas_mapels')->onDelete('cascade');
        });

        Schema::create('soal_detail', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('ujian_id'); // relasi ke ujian_soal
        $table->text('pertanyaan');
        $table->string('pilihan_a');
        $table->string('pilihan_b');
        $table->string('pilihan_c');
        $table->string('pilihan_d');
        $table->enum('jawaban_benar', ['A','B','C','D']);
        $table->timestamps();

        $table->foreign('ujian_id')->references('id')->on('ujian_soal')->onDelete('cascade');
    });

    }

    public function down()
    {
        Schema::dropIfExists('soal_detail');
        Schema::dropIfExists('ujian_soal');
    }
}
