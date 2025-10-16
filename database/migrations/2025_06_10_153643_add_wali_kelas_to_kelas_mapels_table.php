<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
    {
        Schema::table('kelas_mapels', function (Blueprint $table) {
            $table->string('wali_kelas')->nullable()->after('deskripsi');
        });
    }

    public function down()
    {
        Schema::table('kelas_mapels', function (Blueprint $table) {
            $table->dropColumn('wali_kelas');
        });
    }

};
