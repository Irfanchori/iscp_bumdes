<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keuangan', function (Blueprint $table) {
            $table->timestamp('submitted_at')->nullable()->after('saldo');
        });

        // Backfill: transaksi lama pada periode yang sudah punya record verifikasi
        // dianggap sudah pernah dikirim.
        DB::statement(
            "UPDATE keuangan SET submitted_at = NOW() WHERE id_periode IN (SELECT id_periode FROM verifikasi)"
        );
    }

    public function down(): void
    {
        Schema::table('keuangan', function (Blueprint $table) {
            $table->dropColumn('submitted_at');
        });
    }
};