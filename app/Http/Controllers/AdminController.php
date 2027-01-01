<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pelanggan;
use App\Models\TransaksiCuci;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function cekAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard');
        }
        return null;
    }

    private function sinkronisasiNoAntrean()
    {
        TransaksiCuci::where('status_pengerjaan', 'selesai')
            ->whereNotNull('no_antrean')
            ->update(['no_antrean' => null]);

        foreach (['motor', 'mobil'] as $jenis) {
            $antreanAktif = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])
                ->whereHas('pelanggan', function ($q) use ($jenis) {
                    $q->where('jenis_kendaraan', $jenis);
                })
                ->orderByRaw("FIELD(status_pengerjaan, 'dicuci', 'menunggu')")
                ->orderBy('created_at', 'asc')
                ->orderBy('id_transaksi', 'asc')
                ->get();

            foreach ($antreanAktif as $index => $item) {
                $nomorBaru = $index + 1;
                if ((int) $item->no_antrean !== $nomorBaru) {
                    $item->no_antrean = $nomorBaru;
                    $item->save();
                }
            }
        }
    }

    public function dashboard()
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $totalPelanggan = Pelanggan::count();
        $totalPaket = PaketLayanan::count();
        $totalTransaksi = TransaksiCuci::count();
        $totalAntrean = TransaksiCuci::whereIn('status_pengerjaan', ['dicuci', 'menunggu'])->count();

        $pendapatanBulanIni = TransaksiCuci::where('status_pengerjaan', 'selesai')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get()
            ->sum(fn ($item) => $item->klaim_voucher ? 0 : (int) $item->total_bayar);

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalPaket',
            'totalTransaksi',
            'totalAntrean',
            'pendapatanBulanIni'
        ));
    }

    public function pelanggan()
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $pelanggans = Pelanggan::withCount('transaksi')
            ->latest()
            ->get();

        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function antrean()
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $this->sinkronisasiNoAntrean();

        $antreans = TransaksiCuci::with(['pelanggan', 'paket'])
            ->orderByRaw("FIELD(status_pengerjaan, 'dicuci', 'menunggu', 'selesai')")
            ->orderBy('no_antrean', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.antrean', compact('antreans'));
    }

    public function updateStatus(Request $request, $id)
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $request->validate([
            'status_pengerjaan' => ['required', 'in:menunggu,dicuci,selesai'],
        ]);

        $transaksi = TransaksiCuci::with('pelanggan')->findOrFail($id);
        $statusSebelumnya = strtolower(trim($transaksi->status_pengerjaan));
        $statusBaru = $request->status_pengerjaan;

        DB::transaction(function () use ($transaksi, $statusSebelumnya, $statusBaru) {
            $transaksi->status_pengerjaan = $statusBaru;

            if ($statusSebelumnya !== 'selesai' && $statusBaru === 'selesai') {
                if (!$transaksi->klaim_voucher && $transaksi->pelanggan) {
                    $transaksi->pelanggan->increment('jumlah_voucher');
                    $transaksi->pelanggan->refresh();

                    $transaksi->voucher_perubahan = 1;
                    $transaksi->sisa_voucher = $transaksi->pelanggan->jumlah_voucher;
                }
            } elseif ($statusSebelumnya === 'selesai' && $statusBaru !== 'selesai') {
                if (!$transaksi->klaim_voucher && $transaksi->pelanggan) {
                    if ($transaksi->pelanggan->jumlah_voucher > 0) {
                        $transaksi->pelanggan->decrement('jumlah_voucher');
                        $transaksi->pelanggan->refresh();
                    }

                    $transaksi->voucher_perubahan = 0;
                    $transaksi->sisa_voucher = $transaksi->pelanggan->jumlah_voucher;
                }
            }

            $transaksi->save();
            $this->sinkronisasiNoAntrean();
        });

        return back()->with('success', 'Status antrean berhasil diperbarui.');
    }

    public function transaksi()
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $transaksis = TransaksiCuci::with(['pelanggan', 'paket'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->get();

        return view('admin.transaksi', compact('transaksis'));
    }

    public function paket()
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $pakets = PaketLayanan::withCount('transaksi')
            ->orderBy('id_paket', 'asc')
            ->get();

        return view('admin.paket', compact('pakets'));
    }

    public function storePaket(Request $request)
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100', 'unique:paket_layanan,nama_paket'],
            'harga_motor' => ['required', 'integer', 'min:0'],
            'harga_mobil' => ['required', 'integer', 'min:0'],
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'nama_paket.unique' => 'Nama paket sudah ada.',
            'harga_motor.required' => 'Harga motor wajib diisi.',
            'harga_motor.integer' => 'Harga motor harus berupa angka bulat.',
            'harga_motor.min' => 'Harga motor tidak boleh negatif.',
            'harga_mobil.required' => 'Harga mobil wajib diisi.',
            'harga_mobil.integer' => 'Harga mobil harus berupa angka bulat.',
            'harga_mobil.min' => 'Harga mobil tidak boleh negatif.',
        ]);

        PaketLayanan::create($validated);

        return back()->with('success', 'Paket layanan berhasil ditambahkan.');
    }

    public function updatePaket(Request $request, $id)
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $paket = PaketLayanan::findOrFail($id);

        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100', 'unique:paket_layanan,nama_paket,' . $paket->id_paket . ',id_paket'],
            'harga_motor' => ['required', 'integer', 'min:0'],
            'harga_mobil' => ['required', 'integer', 'min:0'],
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'nama_paket.unique' => 'Nama paket sudah digunakan paket lain.',
            'harga_motor.required' => 'Harga motor wajib diisi.',
            'harga_motor.integer' => 'Harga motor harus berupa angka bulat.',
            'harga_motor.min' => 'Harga motor tidak boleh negatif.',
            'harga_mobil.required' => 'Harga mobil wajib diisi.',
            'harga_mobil.integer' => 'Harga mobil harus berupa angka bulat.',
            'harga_mobil.min' => 'Harga mobil tidak boleh negatif.',
        ]);

        $paket->update($validated);

        return back()->with('success', 'Paket layanan berhasil diperbarui.');
    }

    public function destroyPaket($id)
    {
        if ($redirect = $this->cekAdmin()) return $redirect;

        $paket = PaketLayanan::findOrFail($id);

        if (TransaksiCuci::where('id_paket', $paket->id_paket)->exists()) {
            return back()->withErrors([
                'paket' => "Paket \"{$paket->nama_paket}\" tidak bisa dihapus karena sudah dipakai pada data transaksi.",
            ]);
        }

        $paket->delete();

        return back()->with('success', 'Paket layanan berhasil dihapus.');
    }
}