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
        Schema::create('keuangan', function (Blueprint $table) {
            $table->id('id_keuangan');
            $table->unsignedBigInteger('id_periode'); // FK
            $table->date('tanggal');
            $table->string('no_bukti', 20);
            $table->text('uraian');
            $table->decimal('pemasukan', 12, 2)->default(0.00);
            $table->decimal('pengeluaran', 12, 2)->default(0.00);
            $table->decimal('saldo', 12, 2)->default(0.00);
            $table->timestamps();

            // Relasi Foreign Key
            $table->foreign('id_periode')
                ->references('id_periode')->on('periode')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan');
    }
};
