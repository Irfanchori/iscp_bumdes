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
         Schema::create('admin', function (Blueprint $table) {
            $table->id('id_admin'); // Int 11, PK, Auto Increment
            $table->string('nama_admin', 100);
            $table->string('username', 50)->unique(); // Ditambahkan unique sesuai query DDL Anda
            $table->string('password', 255); // Standar Laravel
            $table->string('email', 100)->unique(); // Ditambahkan unique sesuai query DDL Anda
            $table->string('no_tlpn', 15);
            $table->timestamps(); // Opsional (created_at, updated_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
