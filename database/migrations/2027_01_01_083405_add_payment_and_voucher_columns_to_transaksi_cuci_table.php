<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_cuci', function (Blueprint $table) {
            $table->string('no_transaksi', 20)->nullable()->unique()->after('id_transaksi');
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris', 'voucher'])
                ->default('tunai')
                ->after('total_bayar');
            $table->unsignedInteger('uang_diterima')->nullable()->after('metode_pembayaran');
            $table->unsignedInteger('kembalian')->nullable()->after('uang_diterima');
            $table->smallInteger('voucher_perubahan')->default(0)->after('klaim_voucher');
            $table->unsignedInteger('sisa_voucher')->nullable()->after('voucher_perubahan');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_cuci', function (Blueprint $table) {
            $table->dropUnique(['no_transaksi']);
            $table->dropColumn([
                'no_transaksi',
                'metode_pembayaran',
                'uang_diterima',
                'kembalian',
                'voucher_perubahan',
                'sisa_voucher',
            ]);
        });
    }
};