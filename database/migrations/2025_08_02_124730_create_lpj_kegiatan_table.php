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
        Schema::create('lpj_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_organisasi');
            $table->string('nama_kegiatan');
            $table->string('no_hp');
            $table->date('tanggal_pelaksanaan');
            $table->string('file_lpj');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lpj_kegiatan');
    }
};
