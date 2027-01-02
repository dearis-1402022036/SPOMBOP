@extends('layouts.user')
@section('title', 'Beranda - Kinclong.id')

@section('content')
    @php
        $labelJenis = ucfirst($pelanggan->jenis_kendaraan);
        $punyaTransaksiAktif = isset($transaksiAktif) && $transaksiAktif !== null;
        $kodeAktif = $punyaTransaksiAktif
            ? ($transaksiAktif->no_transaksi ?: ('K-' . str_pad($transaksiAktif->getKey(), 4, '0', STR_PAD_LEFT)))
            : null;
        $statusAktif = $punyaTransaksiAktif ? strtolower(trim($transaksiAktif->status_pengerjaan ?? '')) : '';

        $poinVoucher = (int) $pelanggan->jumlah_voucher;
        $targetVoucher = 5;
        $segmenTerisi = min(max(0, $poinVoucher), $targetVoucher);
        $siapKlaim = $poinVoucher >= $targetVoucher;
        $sisaLebih = max(0, $poinVoucher - $targetVoucher);
    @endphp

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Hero Banner (gaya sama dengan Panel Admin) --}}
    <section class="hero-kinclong text-center py-5 px-4 mb-4">
        <h1 class="fw-bold mb-2">Kinclong.id — Cuci Bersih, Kilap Maksimal</h1>
        <p class="mb-4 mx-auto">
            Halo, {{ auth()->user()->name }}. Pantau data kendaraan, poin voucher cuci gratis, dan antrean kendaraan Anda dengan rapi.
        </p>
        <a href="{{ route('user.layanan') }}" class="btn btn-light fw-semibold px-4 py-2">Pilih Layanan</a>
    </section>

    {{-- 4 Kartu Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card-kinclong p-4 h-100">
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                        <circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>
                    </svg>
                    <span>Kendaraan Aktif</span>
                </div>
                <h3 class="fw-bold mb-1">{{ $labelJenis }}</h3>
                <div class="stat-card-sub text-truncate" title="{{ ($pelanggan->tipe_kendaraan ?: '-') . ' • ' . $pelanggan->no_plat }}">
                    {{ $pelanggan->tipe_kendaraan ?: '-' }} &middot; {{ $pelanggan->no_plat }}
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card-kinclong p-4 h-100">
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Spot Cuci {{ $labelJenis }}</span>
                </div>
                @if ($jumlahAntreanAktif === 0)
                    <h3 class="fw-bold mb-1">Kosong</h3>
                    <div class="stat-card-sub">Pesan sekarang langsung dicuci</div>
                @else
                    <h3 class="fw-bold mb-1">{{ $jumlahAntreanAktif }} {{ $labelJenis }}</h3>
                    <div class="stat-card-sub">
                        @if ($punyaTransaksiAktif && $transaksiAktif->no_antrean)
                            Anda di antrean ke-{{ $transaksiAktif->no_antrean }}
                        @else
                            Jika pesan, masuk ke-{{ $jumlahAntreanAktif + 1 }}
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card-kinclong p-4 h-100">
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>
                    </svg>
                    <span>Status Pesanan</span>
                </div>
                @if ($punyaTransaksiAktif)
                    <h3 class="fw-bold mb-1">{{ $statusAktif === 'dicuci' ? 'Dicuci' : 'Menunggu' }}</h3>
                    <div class="stat-card-sub">{{ $kodeAktif }}</div>
                @else
                    <h3 class="fw-bold mb-1">Tidak Ada</h3>
                    <div class="stat-card-sub">Siap membuat pesanan baru</div>
                @endif
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card-kinclong p-4 h-100">
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span>Total Transaksi</span>
                </div>
                <h3 class="fw-bold mb-1">{{ $riwayats->count() }}</h3>
                <div class="stat-card-sub">Riwayat cuci akun ini</div>
            </div>
        </div>
    </div>

    {{-- Banner Lebar Voucher Pelanggan (5 segmen, gaya sama dengan kartu Pendapatan Admin) --}}
    <div class="card stat-card-kinclong p-4 mb-0">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="flex-grow-1">
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                        <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                    </svg>
                    <span>Voucher Pelanggan</span>
                </div>
                <h3 class="fw-bold mb-2">{{ $poinVoucher }} / {{ $targetVoucher }}</h3>
                <div class="voucher-bars voucher-bars-dark" aria-label="Progres voucher {{ $segmenTerisi }} dari {{ $targetVoucher }}">
                    @for ($i = 1; $i <= $targetVoucher; $i++)
                        <span class="voucher-seg {{ $i <= $segmenTerisi ? ($siapKlaim ? 'ready' : 'filled') : '' }}"></span>
                    @endfor
                </div>
                <div class="stat-card-sub">
                    Tukar 5 voucher untuk satu kali cuci gratis.
                    @if ($siapKlaim)
                        <span class="voucher-ready-text fw-semibold ms-1">
                            Bisa diklaim untuk 1x cuci gratis!
                            @if ($sisaLebih > 0)
                                (+{{ $sisaLebih }} poin tersisa)
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('user.layanan') }}" class="btn btn-light fw-semibold px-4 py-2">
                    {{ $siapKlaim ? 'Klaim Voucher' : 'Lihat Layanan' }}
                </a>
            </div>
        </div>
    </div>

    @if ($punyaTransaksiAktif)
        <div class="alert alert-warning border-0 shadow-sm small mt-4 mb-0">
            Kendaraan Anda (<strong>{{ $pelanggan->no_plat }}</strong>) masih dalam proses transaksi
            <strong>{{ $kodeAktif }}</strong> — <strong>{{ $transaksiAktif->paket->nama_paket ?? '-' }}</strong>
            ({{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}).
            Tunggu hingga admin mengubah status menjadi <strong>Selesai</strong> sebelum memesan layanan baru atau mengubah data kendaraan.
        </div>
    @endif
@endsection