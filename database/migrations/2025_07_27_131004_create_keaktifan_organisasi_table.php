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
        Schema::create('keaktifan_organisasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_organisasi');
            $table->string('nama_kegiatan');
            $table->string('nama_ketua');
            $table->string('prodi');
            $table->string('nim');
            $table->string('no_hp');
            $table->date('tanggal_pelaksana');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keaktifan_organisasi');
    }
};
