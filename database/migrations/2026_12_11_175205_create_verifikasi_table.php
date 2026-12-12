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
        Schema::create('verifikasi', function (Blueprint $table) {
            $table->id('id_verifikasi');
            $table->unsignedBigInteger('id_periode'); // FK
            
            // PERHATIKAN: Dibuat nullable() agar tidak error saat pengajuan awal
            $table->unsignedBigInteger('id_admin')->nullable(); 
            $table->date('tanggal_verifikasi')->nullable();
            
            $table->enum('status_verifikasi', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();

            // Relasi Foreign Key
            $table->foreign('id_periode')
                ->references('id_periode')->on('periode')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('id_admin')
                ->references('id_admin')->on('admin')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi');
    }
};
