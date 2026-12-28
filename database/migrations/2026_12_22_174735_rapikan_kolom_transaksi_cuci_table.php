<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE transaksi_cuci MODIFY status_pengerjaan VARCHAR(30) NOT NULL DEFAULT 'menunggu'");
        DB::statement("UPDATE transaksi_cuci SET status_pengerjaan = LOWER(status_pengerjaan)");
        DB::statement("UPDATE transaksi_cuci SET status_pengerjaan = 'dicuci' WHERE status_pengerjaan LIKE '%cuci%'");
        DB::statement("UPDATE transaksi_cuci SET status_pengerjaan = 'menunggu' WHERE status_pengerjaan NOT IN ('menunggu', 'dicuci', 'selesai')");
        DB::statement("ALTER TABLE transaksi_cuci MODIFY status_pengerjaan ENUM('menunggu', 'dicuci', 'selesai') NOT NULL DEFAULT 'menunggu'");

        Schema::table('transaksi_cuci', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi_cuci', 'tanggal_booking')) {
                $table->dropColumn('tanggal_booking');
            }
            if (Schema::hasColumn('transaksi_cuci', 'jam_booking')) {
                $table->dropColumn('jam_booking');
            }
            if (!Schema::hasColumn('transaksi_cuci', 'no_antrean')) {
                $table->unsignedInteger('no_antrean')->nullable()->after('id_paket');
            }
        });

        $aktif = DB::table('transaksi_cuci')
            ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->orderByRaw("FIELD(status_pengerjaan, 'dicuci', 'menunggu')")
            ->orderBy('created_at', 'asc')
            ->orderBy('id_transaksi', 'asc')
            ->get();

        foreach ($aktif as $index => $row) {
            DB::table('transaksi_cuci')
                ->where('id_transaksi', $row->id_transaksi)
                ->update(['no_antrean' => $index + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('transaksi_cuci', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi_cuci', 'no_antrean')) {
                $table->dropColumn('no_antrean');
            }
            if (!Schema::hasColumn('transaksi_cuci', 'tanggal_booking')) {
                $table->date('tanggal_booking')->nullable()->after('id_paket');
            }
            if (!Schema::hasColumn('transaksi_cuci', 'jam_booking')) {
                $table->string('jam_booking', 10)->nullable()->after('tanggal_booking');
            }
        });

        DB::statement("ALTER TABLE transaksi_cuci MODIFY status_pengerjaan ENUM('Menunggu', 'Dicuci', 'Selesai') NOT NULL DEFAULT 'Menunggu'");
    }
};