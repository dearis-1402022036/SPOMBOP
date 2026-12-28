<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pelanggan;
use App\Models\TransaksiCuci;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showLengkapiData()
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->pelanggan) {
            return redirect()->route('user.dashboard');
        }

        return view('user.lengkapi-data');
    }

    public function storeLengkapiData(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->pelanggan) {
            return redirect()->route('user.dashboard');
        }

        $request->validate([
            'no_hp' => ['required', 'string', 'max:20'],
            'no_plat' => ['required', 'string', 'max:20'],
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
        ]);

        Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'no_hp' => $request->no_hp,
            'no_plat' => strtoupper($request->no_plat),
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'jumlah_voucher' => 0,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Data kendaraan berhasil disimpan!');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('lengkapi-data');
        }

        $jenisKendaraan = strtolower($pelanggan->jenis_kendaraan);
        $pakets = PaketLayanan::all();
        $riwayats = $pelanggan->transaksi()->with('paket')->latest()->get();

        $jumlahAntreanAktif = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->whereHas('pelanggan', function ($q) use ($jenisKendaraan) {
                $q->where('jenis_kendaraan', $jenisKendaraan);
            })
            ->count();

        return view('user.dashboard', compact(
            'pelanggan',
            'pakets',
            'riwayats',
            'jumlahAntreanAktif'
        ));
    }

    public function storeBooking(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('lengkapi-data');
        }

        $request->validate([
            'id_paket' => ['required', 'exists:paket_layanan,id_paket'],
        ]);

        $paket = PaketLayanan::findOrFail($request->id_paket);
        $jenisKendaraan = strtolower($pelanggan->jenis_kendaraan);
        $labelJenis = ucfirst($jenisKendaraan);

        $hargaSatuan = $jenisKendaraan === 'mobil'
            ? $paket->harga_mobil
            : $paket->harga_motor;

        $klaimVoucher = false;
        $totalBayar = $hargaSatuan;

        if ($request->has('klaim_voucher') && $pelanggan->jumlah_voucher >= 5) {
            $klaimVoucher = true;
            $totalBayar = 0;
            $pelanggan->decrement('jumlah_voucher', 5);
        }

        $jumlahAntreanSekarang = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->whereHas('pelanggan', function ($q) use ($jenisKendaraan) {
                $q->where('jenis_kendaraan', $jenisKendaraan);
            })
            ->count();

        $statusAwal = $jumlahAntreanSekarang === 0 ? 'dicuci' : 'menunggu';
        $nomorAntrean = $jumlahAntreanSekarang + 1;

        TransaksiCuci::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'id_paket' => $paket->id_paket,
            'no_antrean' => $nomorAntrean,
            'harga_satuan' => $hargaSatuan,
            'klaim_voucher' => $klaimVoucher,
            'total_bayar' => $totalBayar,
            'status_pengerjaan' => $statusAwal,
        ]);

        if ($statusAwal === 'dicuci') {
            $pesan = "Pembayaran berhasil! Spot {$labelJenis} sedang kosong, kendaraan Anda langsung masuk Antrean {$labelJenis} ke-{$nomorAntrean} (Sedang Dicuci).";
        } else {
            $pesan = "Pembayaran berhasil! Anda masuk ke Antrean {$labelJenis} ke-{$nomorAntrean} (Menunggu Antrean).";
        }

        return redirect()->route('user.dashboard')->with('success', $pesan);
    }
}