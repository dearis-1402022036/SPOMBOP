<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Kinclong.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .paket-card {
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .paket-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .1) !important;
        }
    </style>
</head>
<body class="bg-light">
    @php
        $labelJenis = ucfirst($pelanggan->jenis_kendaraan);
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">Kinclong.id</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Info Kendaraan, Voucher & Kondisi Spot Kendaraan User --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h6 class="fw-bold text-muted mb-2">Data Kendaraan Anda</h6>
                    <p class="mb-1"><strong>Jenis:</strong> {{ $labelJenis }}</p>
                    <p class="mb-1"><strong>No. Plat:</strong> {{ $pelanggan->no_plat }}</p>
                    <p class="mb-0"><strong>No. HP:</strong> {{ $pelanggan->no_hp }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h6 class="fw-bold text-muted mb-2">Poin Voucher Cuci Gratis</h6>
                    <h2 class="text-primary fw-bold mb-1">{{ $pelanggan->jumlah_voucher }} / 5</h2>
                    <p class="text-muted small mb-0">
                        @if ($pelanggan->jumlah_voucher >= 5)
                            Bisa diklaim untuk 1x cuci gratis!
                        @else
                            Kumpulkan 5x cuci untuk 1x gratis.
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h6 class="fw-bold text-muted mb-2">Spot Cuci {{ $labelJenis }}</h6>
                    @if ($jumlahAntreanAktif === 0)
                        <h4 class="text-success fw-bold mb-1">Sedang Kosong</h4>
                        <p class="text-muted small mb-0">Pesan sekarang langsung dicuci ({{ $labelJenis }} Ke-1).</p>
                    @else
                        <h4 class="text-warning fw-bold mb-1">{{ $jumlahAntreanAktif }} {{ $labelJenis }}</h4>
                        <p class="text-muted small mb-0">Jika pesan sekarang, Anda masuk Antrean {{ $labelJenis }} ke-{{ $jumlahAntreanAktif + 1 }}.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Layanan Khusus Jenis Kendaraan User --}}
        <div class="mb-3">
            <h5 class="fw-bold mb-0">Pilih Layanan Cuci — Khusus {{ $labelJenis }}</h5>
            <small class="text-muted">Klik salah satu layanan untuk melihat rincian harga dan melakukan pembayaran.</small>
        </div>

        <div class="row g-3 mb-5">
            @foreach ($pakets as $paket)
                @php
                    $harga = strtolower($pelanggan->jenis_kendaraan) === 'mobil' ? $paket->harga_mobil : $paket->harga_motor;
                @endphp
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 h-100 paket-card d-flex flex-column justify-content-between"
                         data-bs-toggle="modal" data-bs-target="#bayarModal{{ $paket->getKey() }}">
                        <div>
                            <span class="badge bg-info text-dark mb-2">Khusus {{ $labelJenis }}</span>
                            <h5 class="fw-bold mb-2">{{ $paket->nama_paket }}</h5>
                            <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($harga, 0, ',', '.') }}</h4>
                        </div>
                        <button type="button" class="btn btn-outline-primary w-100">Pilih Layanan</button>
                    </div>
                </div>

                {{-- Modal Konfirmasi & Bayar --}}
                <div class="modal fade" id="bayarModal{{ $paket->getKey() }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('user.booking.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_paket" value="{{ $paket->getKey() }}">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Konfirmasi &amp; Bayar</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="bg-light rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Layanan</span>
                                            <span class="fw-semibold">{{ $paket->nama_paket }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Kendaraan</span>
                                            <span>{{ $labelJenis }} ({{ $pelanggan->no_plat }})</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Harga {{ $labelJenis }}</span>
                                            <span class="fw-bold text-primary">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    @if ($jumlahAntreanAktif === 0)
                                        <div class="alert alert-success py-2 small mb-3">
                                            Spot cuci <strong>{{ $labelJenis }}</strong> sedang <strong>kosong</strong>. Setelah klik <strong>Bayar</strong>, kendaraan Anda langsung <strong>Sedang Dicuci ({{ $labelJenis }} Ke-1)</strong>.
                                        </div>
                                    @else
                                        <div class="alert alert-warning py-2 small mb-3">
                                            Saat ini ada <strong>{{ $jumlahAntreanAktif }} {{ strtolower($labelJenis) }}</strong> di antrean Spot {{ $labelJenis }}. Setelah klik <strong>Bayar</strong>, Anda masuk <strong>Antrean {{ $labelJenis }} ke-{{ $jumlahAntreanAktif + 1 }} (Menunggu Antrean)</strong>.
                                        </div>
                                    @endif

                                    @if ($pelanggan->jumlah_voucher >= 5)
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="klaim_voucher" value="1"
                                                   id="voucher{{ $paket->getKey() }}"
                                                   data-target="totalBayar{{ $paket->getKey() }}"
                                                   data-harga="Rp {{ number_format($harga, 0, ',', '.') }}"
                                                   onchange="document.getElementById(this.dataset.target).innerText = this.checked ? 'Rp 0 (Gratis Voucher)' : this.dataset.harga">
                                            <label class="form-check-label text-success fw-semibold" for="voucher{{ $paket->getKey() }}">
                                                Gunakan 5 poin voucher (Gratis 1x cuci)
                                            </label>
                                        </div>
                                    @endif

                                    <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Total Bayar</span>
                                        <span class="fs-5 fw-bold text-primary" id="totalBayar{{ $paket->getKey() }}">
                                            Rp {{ number_format($harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary fw-semibold px-4">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Riwayat & Status Antrean User --}}
        <h5 class="fw-bold mb-3">Riwayat &amp; Status Antrean Anda</h5>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Antrean</th>
                            <th>Paket Layanan</th>
                            <th>Waktu Masuk</th>
                            <th>Total Bayar</th>
                            <th>Status Antrean</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayats as $r)
                            @php
                                $posisi = $r->no_antrean;
                                $status = strtolower(trim($r->status_pengerjaan ?? ''));
                            @endphp
                            <tr>
                                <td>
                                    @if ($posisi)
                                        <span class="badge bg-dark fs-6">{{ $labelJenis }} Ke-{{ $posisi }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $r->paket->nama_paket ?? '-' }}</td>
                                <td>{{ $r->created_at ? $r->created_at->format('d/m/Y H:i') . ' WIB' : '-' }}</td>
                                <td>
                                    @if ($r->klaim_voucher)
                                        <span class="text-success fw-semibold">Gratis (Voucher)</span>
                                    @else
                                        Rp {{ number_format($r->total_bayar, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    @if ($status === 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu Antrean</span>
                                        @if ($posisi && $posisi > 1)
                                            <div class="small text-muted">{{ $posisi - 1 }} {{ strtolower($labelJenis) }} di depan Anda</div>
                                        @endif
                                    @elseif ($status === 'dicuci')
                                        <span class="badge bg-primary">Sedang Dicuci</span>
                                    @elseif ($status === 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $r->status_pengerjaan ?: 'Kosong' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada antrean. Pilih layanan di atas untuk mulai cuci.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>