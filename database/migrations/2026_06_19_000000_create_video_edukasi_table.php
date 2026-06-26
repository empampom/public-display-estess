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
        Schema::create('video_edukasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('tipe', ['youtube', 'file'])->default('youtube');
            $table->string('url'); // link youtube atau path file upload
            $table->integer('urutan')->default(0);
            $table->tinyInteger('flag_aktif')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('video_edukasi');
    }
};
