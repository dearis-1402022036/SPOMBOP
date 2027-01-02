<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pelanggan;
use App\Models\TransaksiCuci;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
            'tipe_kendaraan' => ['required', 'string', 'max:100'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'no_plat.required' => 'Nomor plat kendaraan wajib diisi.',
            'no_plat.max' => 'Nomor plat kendaraan maksimal 20 karakter.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
            'jenis_kendaraan.in' => 'Jenis kendaraan harus motor atau mobil.',
            'tipe_kendaraan.required' => 'Tipe kendaraan wajib diisi.',
            'tipe_kendaraan.max' => 'Tipe kendaraan maksimal 100 karakter.',
        ]);

        Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'no_hp' => $request->no_hp,
            'no_plat' => strtoupper($request->no_plat),
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tipe_kendaraan' => trim($request->tipe_kendaraan),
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

        $transaksiAktif = $pelanggan->transaksi()
            ->with('paket')
            ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->first();

        $jumlahAntreanAktif = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->whereHas('pelanggan', function ($q) use ($jenisKendaraan) {
                $q->where('jenis_kendaraan', $jenisKendaraan);
            })
            ->count();

        return view('user.dashboard', compact(
            'pelanggan',
            'pakets',
            'riwayats',
            'jumlahAntreanAktif',
            'transaksiAktif'
        ));
    }

    public function layanan()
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

        $transaksiAktif = $pelanggan->transaksi()
            ->with('paket')
            ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->first();

        $jumlahAntreanMobil = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->whereHas('pelanggan', function ($q) {
                $q->where('jenis_kendaraan', 'mobil');
            })
            ->count();

        $jumlahAntreanMotor = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->whereHas('pelanggan', function ($q) {
                $q->where('jenis_kendaraan', 'motor');
            })
            ->count();

        $jumlahAntreanAktif = $jenisKendaraan === 'mobil'
            ? $jumlahAntreanMobil
            : $jumlahAntreanMotor;

        return view('user.layanan', compact(
            'pelanggan',
            'pakets',
            'transaksiAktif',
            'jumlahAntreanAktif',
            'jumlahAntreanMobil',
            'jumlahAntreanMotor'
        ));
    }

    public function editKendaraan()
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('lengkapi-data');
        }

        $transaksiAktif = $pelanggan->transaksi()
            ->with('paket')
            ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->first();

        return view('user.data-kendaraan', compact(
            'pelanggan',
            'transaksiAktif'
        ));
    }

    public function updateKendaraan(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard');
        }

        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('lengkapi-data');
        }

        $validated = $request->validate([
            'no_hp' => ['required', 'string', 'max:20'],
            'no_plat' => ['required', 'string', 'max:20'],
            'tipe_kendaraan' => ['required', 'string', 'max:100'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'no_plat.required' => 'Nomor plat kendaraan wajib diisi.',
            'no_plat.max' => 'Nomor plat kendaraan maksimal 20 karakter.',
            'tipe_kendaraan.required' => 'Tipe kendaraan wajib diisi.',
            'tipe_kendaraan.max' => 'Tipe kendaraan maksimal 100 karakter.',
        ]);

        $berhasil = DB::transaction(function () use ($pelanggan, $validated) {
            $pelangganLocked = Pelanggan::where('id_pelanggan', $pelanggan->id_pelanggan)
                ->lockForUpdate()
                ->firstOrFail();

            $masihAktif = $pelangganLocked->transaksi()
                ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
                ->exists();

            if ($masihAktif) {
                return false;
            }

            // jenis_kendaraan sengaja tidak ikut di-update agar tetap terkunci sesuai pendaftaran awal
            $pelangganLocked->update([
                'no_hp' => trim($validated['no_hp']),
                'no_plat' => strtoupper(trim($validated['no_plat'])),
                'tipe_kendaraan' => trim($validated['tipe_kendaraan']),
            ]);

            return true;
        });

        if (!$berhasil) {
            return redirect()->route('user.kendaraan.edit')->withErrors([
                'kendaraan' => 'Tidak dapat mengubah data kendaraan selama masih ada antrean atau proses pencucian yang aktif. Tunggu hingga status selesai terlebih dahulu.',
            ]);
        }

        return redirect()->route('user.kendaraan.edit')->with('success', 'Data kendaraan berhasil diperbarui!');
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

        $masihAktif = $pelanggan->transaksi()
            ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
            ->exists();

        if ($masihAktif) {
            return redirect()->route('user.dashboard')->withErrors([
                'booking' => 'Kendaraan Anda masih dalam antrean atau proses pencucian. Tunggu hingga status selesai sebelum membuat pesanan baru.',
            ]);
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

        $klaimVoucher = $request->boolean('klaim_voucher') && $pelanggan->jumlah_voucher >= 5;
        $totalBayar = $klaimVoucher ? 0 : $hargaSatuan;

        if ($klaimVoucher) {
            $metodePembayaran = 'voucher';
            $uangDiterima = null;
            $kembalian = null;
            $voucherPerubahan = -5;
        } else {
            $request->validate([
                'metode_pembayaran' => ['required', 'in:tunai,transfer,qris'],
                'uang_diterima' => ['nullable', 'required_if:metode_pembayaran,tunai', 'integer', 'min:0'],
            ], [
                'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
                'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
                'uang_diterima.required_if' => 'Masukkan nominal uang diterima untuk pembayaran tunai.',
                'uang_diterima.integer' => 'Nominal uang diterima harus berupa angka bulat.',
                'uang_diterima.min' => 'Nominal uang diterima tidak boleh negatif.',
            ]);

            $metodePembayaran = $request->metode_pembayaran;
            $uangDiterima = null;
            $kembalian = null;
            $voucherPerubahan = 0;

            if ($metodePembayaran === 'tunai') {
                $uangDiterima = (int) $request->uang_diterima;

                if ($uangDiterima < $totalBayar) {
                    return back()
                        ->withErrors([
                            'uang_diterima' => 'Uang diterima kurang dari total bayar (Rp' . number_format($totalBayar, 0, ',', '.') . ').',
                        ])
                        ->withInput();
                }

                $kembalian = $uangDiterima - $totalBayar;
            }
        }

        $hasil = DB::transaction(function () use (
            $pelanggan,
            $paket,
            $jenisKendaraan,
            $hargaSatuan,
            $klaimVoucher,
            $voucherPerubahan,
            $totalBayar,
            $metodePembayaran,
            $uangDiterima,
            $kembalian
        ) {
            $pelangganLocked = Pelanggan::where('id_pelanggan', $pelanggan->id_pelanggan)
                ->lockForUpdate()
                ->firstOrFail();

            $sudahAdaAktif = $pelangganLocked->transaksi()
                ->whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
                ->exists();

            if ($sudahAdaAktif) {
                return ['status' => 'aktif'];
            }

            if ($klaimVoucher) {
                if ($pelangganLocked->jumlah_voucher < 5) {
                    return ['status' => 'voucher_kurang'];
                }
                $pelangganLocked->decrement('jumlah_voucher', 5);
                $pelangganLocked->refresh();
            }

            $sisaVoucher = $pelangganLocked->jumlah_voucher;

            $jumlahAntreanSekarang = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
                ->whereHas('pelanggan', function ($q) use ($jenisKendaraan) {
                    $q->where('jenis_kendaraan', $jenisKendaraan);
                })
                ->count();

            $statusAwal = $jumlahAntreanSekarang === 0 ? 'dicuci' : 'menunggu';
            $nomorAntrean = $jumlahAntreanSekarang + 1;

            $transaksi = TransaksiCuci::create([
                'id_pelanggan' => $pelangganLocked->id_pelanggan,
                'id_paket' => $paket->id_paket,
                'no_antrean' => $nomorAntrean,
                'harga_satuan' => $hargaSatuan,
                'klaim_voucher' => $klaimVoucher,
                'voucher_perubahan' => $voucherPerubahan,
                'sisa_voucher' => $sisaVoucher,
                'total_bayar' => $totalBayar,
                'metode_pembayaran' => $metodePembayaran,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'status_pengerjaan' => $statusAwal,
            ]);

            $noTransaksi = 'K-' . str_pad($transaksi->id_transaksi, 4, '0', STR_PAD_LEFT);
            $transaksi->update([
                'no_transaksi' => $noTransaksi,
            ]);

            return [
                'status' => 'ok',
                'status_awal' => $statusAwal,
                'no_antrean' => $nomorAntrean,
                'no_transaksi' => $noTransaksi,
            ];
        });

        if ($hasil['status'] === 'aktif') {
            return redirect()->route('user.dashboard')->withErrors([
                'booking' => 'Kendaraan Anda masih dalam antrean atau proses pencucian. Tunggu hingga status selesai sebelum membuat pesanan baru.',
            ]);
        }

        if ($hasil['status'] === 'voucher_kurang') {
            return redirect()->route('user.dashboard')->withErrors([
                'booking' => 'Poin voucher Anda tidak mencukupi untuk klaim cuci gratis.',
            ]);
        }

        $statusAwal = $hasil['status_awal'];
        $nomorAntrean = $hasil['no_antrean'];
        $noTransaksi = $hasil['no_transaksi'];

        $infoKembalian = ($metodePembayaran === 'tunai' && $kembalian > 0)
            ? ' Kembalian: Rp' . number_format($kembalian, 0, ',', '.') . '.'
            : '';

        if ($statusAwal === 'dicuci') {
            $pesan = "Pembayaran berhasil ({$noTransaksi})! Spot {$labelJenis} sedang kosong, kendaraan Anda langsung masuk Antrean {$labelJenis} ke-{$nomorAntrean} (Sedang Dicuci).{$infoKembalian}";
        } else {
            $pesan = "Pembayaran berhasil ({$noTransaksi})! Anda masuk ke Antrean {$labelJenis} ke-{$nomorAntrean} (Menunggu Antrean).{$infoKembalian}";
        }

        return redirect()->route('user.dashboard')->with('success', $pesan);
    }
}