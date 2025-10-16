<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
   Schema::create('video_materis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('mapel_id')->constrained('kelas_mapels')->onDelete('cascade');
    $table->string('judul');
    $table->string('youtube_url');
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            //
        });
    }
};
