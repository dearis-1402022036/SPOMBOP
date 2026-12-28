@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="hero-kinclong p-4 p-md-5 text-center mb-4 shadow-sm">
        <h1 class="fw-bold mb-2">Kinclong.id — Panel Admin &amp; Antrean</h1>
        <p class="mb-4 opacity-75">Pantau data pelanggan terdaftar, urutan antrean cuci, dan rincian transaksi dengan rapi.</p>
        <a href="{{ route('admin.antrean') }}" class="btn btn-light fw-semibold px-4 text-primary">Lihat Antrean</a>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <p class="text-muted small mb-1">Data Pelanggan</p>
                <h3 class="fw-bold mb-0">{{ $totalPelanggan }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <p class="text-muted small mb-1">Antrean Aktif</p>
                <h3 class="fw-bold text-primary mb-0">{{ $totalAntrean }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <p class="text-muted small mb-1">Total Paket Cuci</p>
                <h3 class="fw-bold mb-0">{{ $totalPaket }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <p class="text-muted small mb-1">Total Transaksi</p>
                <h3 class="fw-bold mb-0">{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>
@endsection