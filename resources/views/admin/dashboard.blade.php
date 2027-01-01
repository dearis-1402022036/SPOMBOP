@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="hero-kinclong p-4 p-md-5 text-center mb-4 shadow-sm">
        <h1 class="fw-bold mb-2">Kinclong.id — Panel Admin &amp; Antrean</h1>
        <p class="mb-4 opacity-75">Pantau data pelanggan terdaftar, urutan antrean cuci, dan rincian transaksi dengan rapi.</p>
        <a href="{{ route('admin.antrean') }}" class="btn btn-light fw-semibold px-4 text-primary">Lihat Antrean</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="flex-shrink-0 text-white"
                         aria-hidden="true">
                        <circle cx="12" cy="8" r="3"/>
                        <path d="M6.5 20v-1.5A4.5 4.5 0 0 1 11 14h2a4.5 4.5 0 0 1 4.5 4.5V20"/>
                        <circle cx="4.5" cy="9.5" r="2"/>
                        <path d="M1.5 19.5v-1A3.5 3.5 0 0 1 5 15h2"/>
                        <circle cx="19.5" cy="9.5" r="2"/>
                        <path d="M22.5 19.5v-1A3.5 3.5 0 0 0 19 15h-2"/>
                    </svg>
                    <span class="fw-bold small text-white">Data Pelanggan</span>
                </div>
                <h3 class="text-white mb-0" style="font-weight: 800;">{{ $totalPelanggan }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="flex-shrink-0 text-white"
                         aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span class="fw-bold small text-white">Antrean Aktif</span>
                </div>
                <h3 class="text-white mb-0" style="font-weight: 800;">{{ $totalAntrean }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="flex-shrink-0 text-white"
                         aria-hidden="true">
                        <path d="M16.5 9.4 7.55 4.24"/>
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.29 7 12 12 20.71 7"/>
                        <line x1="12" x2="12" y1="22" y2="12"/>
                    </svg>
                    <span class="fw-bold small text-white">Total Paket Cuci</span>
                </div>
                <h3 class="text-white mb-0" style="font-weight: 800;">{{ $totalPaket }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="flex-shrink-0 text-white"
                         aria-hidden="true">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/>
                        <path d="M14 8H8"/>
                        <path d="M16 12H8"/>
                        <path d="M13 16H8"/>
                    </svg>
                    <span class="fw-bold small text-white">Total Transaksi</span>
                </div>
                <h3 class="text-white mb-0" style="font-weight: 800;">{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 stat-card-kinclong p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="22"
                                 height="22"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="flex-shrink-0"
                                 aria-hidden="true">
                                <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                                <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                                <circle cx="18" cy="14" r="0.9" fill="currentColor" stroke="none"/>
                            </svg>
                            <span class="fw-bold fs-6 text-white mb-0">
                                Pendapatan Bulan Ini ({{ now()->locale('id')->translatedFormat('F Y') }})
                            </span>
                        </div>
                        <h2 class="text-white mb-0" style="font-weight: 800;">
                            Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}
                        </h2>
                    </div>
                    <a href="{{ route('admin.pendapatan') }}"
                       class="btn btn-light fw-semibold px-3 align-self-start align-self-sm-center"
                       style="color: var(--kinclong-bg-navy); box-shadow: 0 6px 16px rgba(10, 32, 50, 0.24);">
                        Lihat Semua Bulan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection