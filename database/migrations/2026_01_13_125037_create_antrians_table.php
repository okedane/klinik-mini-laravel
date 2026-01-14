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
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_kunjungan');
            $table->integer('nomor_antrian');
            $table->text('keluhan');
            $table->enum('status', ['WAITING','CALLED','DONE','CANCELED'])->default('WAITING');
            $table->timestamps();

            // User tidak boleh daftar 2x dokter & tanggal sama
            $table->unique(['user_id','dokter_id','tanggal_kunjungan']);

            // Nomor antrian unik per dokter & tanggal
            $table->unique(['dokter_id','tanggal_kunjungan','nomor_antrian']);
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
