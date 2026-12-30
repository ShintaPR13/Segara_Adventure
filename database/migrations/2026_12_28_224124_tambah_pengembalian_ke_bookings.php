<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('tanggal_dikembalikan')->nullable();
            $table->unsignedBigInteger('denda')->default(0);
        });

        // Data lama yang sudah selesai dianggap kembali tepat waktu
        DB::table('bookings')->where('status', 'dikembalikan')
            ->update(['tanggal_dikembalikan' => DB::raw('tanggal_kembali')]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['tanggal_dikembalikan', 'denda']);
        });
    }
};