@extends('layouts.admin')

@section('title', 'Pendapatan')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold mb-3">Laporan Pendapatan</h4>

    <form method="GET" action="{{ route('admin.pendapatan') }}" class="row g-2 mb-4">
        <div class="col-auto">
            <select name="bulan" class="form-select">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected((int) $bulan === $m)>
                        {{ \Carbon\Carbon::createFromDate(null, $m, 1)->locale('id')->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-auto">
            <select name="tahun" class="form-select">
                @for ($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" @selected((int) $tahun === $y)>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 stat-card-kinclong h-100">
                <div class="card-body d-flex flex-column justify-content-center">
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
                            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                            <circle cx="18" cy="14" r="0.9" fill="currentColor" stroke="none"/>
                        </svg>
                        <span class="fw-bold small text-white">Pendapatan Bulanan</span>
                    </div>
                    <h4 class="fw-bold text-white mb-0" style="font-weight: 800;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 stat-card-kinclong h-100">
                <div class="card-body d-flex flex-column justify-content-center">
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
                        <span class="fw-bold small text-white">Jumlah Transaksi</span>
                    </div>
                    <h4 class="fw-bold text-white mb-0" style="font-weight: 800;">
                        {{ $jumlahTransaksi }}
                    </h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 stat-card-kinclong h-100">
                <div class="card-body d-flex flex-column justify-content-center">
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
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                            <path d="M12 5v2"/>
                            <path d="M12 11v2"/>
                            <path d="M12 17v2"/>
                        </svg>
                        <span class="fw-bold small text-white">Cuci Gratis</span>
                    </div>
                    <h4 class="fw-bold text-white mb-0" style="font-weight: 800;">
                        {{ $jumlahCuciGratis }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Paket</th>
                        <th>Total Bayar</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $item)
                        @php
                            $jenis = strtolower(trim((string) optional($item->pelanggan)->jenis_kendaraan));
                            $badgeClass = $jenis === 'mobil' ? 'badge-mobil' : ($jenis === 'motor' ? 'badge-motor' : 'bg-secondary');

                            $totalBayar = $item->klaim_voucher ? 0 : (int) $item->total_bayar;

                            $metodeRaw = trim((string) $item->metode_pembayaran);
                            if ($metodeRaw === '') {
                                $metodeLabel = $item->klaim_voucher ? 'Voucher' : '-';
                            } elseif (strtolower($metodeRaw) === 'qris') {
                                $metodeLabel = 'QRIS';
                            } else {
                                $metodeLabel = ucwords(str_replace('_', ' ', strtolower($metodeRaw)));
                            }
                        @endphp
                        <tr>
                            <td>{{ $item->created_at?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ optional($item->pelanggan)->nama_pelanggan ?? '-' }}</td>
                            <td>
                                @if ($jenis !== '')
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($jenis) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ optional($item->paket)->nama_paket ?? '-' }}</td>
                            <td>Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                            <td>{{ $metodeLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada transaksi selesai pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection