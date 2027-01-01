<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransaksiCuci;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendapatanController extends Controller
{
    private function cekAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard');
        }
        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = (int) $request->input('bulan', now()->month);

        $transaksi = TransaksiCuci::with(['pelanggan', 'paket'])
            ->where('status_pengerjaan', 'selesai')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->get();

        $jumlahTransaksi = $transaksi->count();
        $jumlahCuciGratis = $transaksi
            ->filter(fn ($item) => (bool) $item->klaim_voucher)
            ->count();

        $totalPendapatan = $transaksi->sum(function ($item) {
            return $item->klaim_voucher ? 0 : (int) $item->total_bayar;
        });

        return view('admin.pendapatan', compact(
            'tahun',
            'bulan',
            'transaksi',
            'totalPendapatan',
            'jumlahTransaksi',
            'jumlahCuciGratis'
        ));
    }
}