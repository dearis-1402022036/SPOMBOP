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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])->default('user')->after('email');
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->unique()->after('id_pelanggan');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('transaksi_cuci', function (Blueprint $table) {
            $table->date('tanggal_booking')->nullable()->after('id_paket');
            $table->string('jam_booking', 20)->nullable()->after('tanggal_booking');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_cuci', function (Blueprint $table) {
            $table->dropColumn(['tanggal_booking', 'jam_booking']);
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
