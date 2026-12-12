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
        Schema::create('periode', function (Blueprint $table) {
            $table->id('id_periode');
            $table->unsignedBigInteger('id_unit_usaha'); // FK
            $table->string('bulan', 20);
            $table->year('tahun');
            $table->date('tanggal_pengajuan');
            $table->timestamps();

            // Relasi Foreign Key
            $table->foreign('id_unit_usaha')
                ->references('id_unit_usaha')->on('unit_usaha')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
