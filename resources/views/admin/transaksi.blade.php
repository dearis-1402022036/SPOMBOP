@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1 kinclong-page-title">Data Transaksi</h3>
        <p class="mb-0 kinclong-page-subtitle">Klik kode transaksi atau ikon pada kolom <strong>Detail Transaksi</strong> untuk melihat rincian dan status cucian.</p>
    </div>
    <span class="badge rounded-pill bg-white text-secondary border px-3 py-2 fw-medium">
        Total: {{ $transaksis->count() }} transaksi
    </span>
</div>

<div class="kinclong-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0 kinclong-table w-100">
            <thead>
                <tr>
                    <th style="width: 16%;">No. transaksi</th>
                    <th style="width: 15%;">Pelanggan</th>
                    <th style="width: 14%;">Kendaraan</th>
                    <th style="width: 14%;">Paket</th>
                    <th style="width: 9%;">Voucher</th>
                    <th style="width: 12%;">Total bayar</th>
                    <th style="width: 11%;">Status</th>
                    <th style="width: 9%;" class="text-center">Detail Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $transaksi)
                    @php
                        $txId = $transaksi->id_transaksi ?? $transaksi->id;
                        $kodeTransaksi = $transaksi->no_transaksi ?: ('K-' . str_pad($txId, 4, '0', STR_PAD_LEFT));
                        $waktuRingkas = $transaksi->created_at
                            ? $transaksi->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i')
                            : '-';

                        $isGratis = (bool) $transaksi->klaim_voucher;
                        $metodeRaw = strtolower($transaksi->metode_pembayaran ?? ($isGratis ? 'voucher' : 'tunai'));
                        $labelMetode = match ($metodeRaw) {
                            'qris' => 'QRIS',
                            'transfer' => 'Transfer',
                            'voucher' => 'Voucher',
                            default => 'Tunai',
                        };

                        $statusRaw = strtolower($transaksi->status_pengerjaan ?? 'menunggu');
                        $statusLabel = match ($statusRaw) {
                            'dicuci' => 'Dicuci',
                            'selesai' => 'Selesai',
                            default => 'Menunggu',
                        };
                        $statusPillClass = match ($statusRaw) {
                            'dicuci' => 'kinclong-pill-dicuci',
                            'selesai' => 'kinclong-pill-selesai',
                            default => 'kinclong-pill-menunggu',
                        };

                        $perubahan = (int) ($transaksi->voucher_perubahan ?? 0);
                        $mutasiTampil = $perubahan > 0
                            ? '+' . $perubahan
                            : ($perubahan < 0 ? '−' . abs($perubahan) : '0');
                        $sisaVoucher = $transaksi->sisa_voucher ?? ($transaksi->pelanggan?->jumlah_voucher ?? 0);
                    @endphp
                    <tr>
                        <td class="text-nowrap">
                            <button
                                type="button"
                                class="kinclong-code-link"
                                data-bs-toggle="modal"
                                data-bs-target="#detailTransaksi{{ $txId }}"
                            >
                                {{ $kodeTransaksi }}
                            </button>
                            <div class="kinclong-subtext">{{ $waktuRingkas }}</div>
                        </td>
                        <td>
                            <span class="fw-medium text-dark">{{ $transaksi->pelanggan?->nama_pelanggan ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark text-nowrap">{{ $transaksi->pelanggan?->no_plat ?? '-' }}</div>
                            <div class="kinclong-subtext">
                                {{ ucfirst($transaksi->pelanggan?->jenis_kendaraan ?? '-') }}
                                @if ($transaksi->pelanggan?->tipe_kendaraan)
                                    &middot; {{ $transaksi->pelanggan->tipe_kendaraan }}
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="text-dark">{{ $transaksi->paket?->nama_paket ?? '-' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <div class="fw-semibold text-dark">{{ $mutasiTampil }}</div>
                            <div class="kinclong-subtext">Sisa {{ $sisaVoucher }}</div>
                        </td>
                        <td class="text-nowrap">
                            <div class="fw-bold text-dark">Rp{{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</div>
                            <div class="kinclong-subtext">{{ $labelMetode }}</div>
                        </td>
                        <td>
                            <span class="kinclong-status-pill {{ $statusPillClass }}">
                                <span class="kinclong-status-dot"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button
                                type="button"
                                class="kinclong-btn-icon"
                                data-bs-toggle="modal"
                                data-bs-target="#detailTransaksi{{ $txId }}"
                                title="Lihat Detail Transaksi"
                                aria-label="Lihat Detail Transaksi {{ $kodeTransaksi }}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M1.92.506a.5.5 0 0 1 .434.14L3 1.293l.646-.647a.5.5 0 0 1 .708 0L5 1.293l.646-.647a.5.5 0 0 1 .708 0L7 1.293l.646-.647a.5.5 0 0 1 .708 0L9 1.293l.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .801.13l.5 1A.5.5 0 0 1 15 2v12a.5.5 0 0 1-.053.224l-.5 1a.5.5 0 0 1-.8.13L13 14.707l-.646.647a.5.5 0 0 1-.708 0L11 14.707l-.646.647a.5.5 0 0 1-.708 0L9 14.707l-.646.647a.5.5 0 0 1-.708 0L7 14.707l-.646.647a.5.5 0 0 1-.708 0L5 14.707l-.646.647a.5.5 0 0 1-.708 0L3 14.707l-.646.647a.5.5 0 0 1-.801-.13l-.5-1A.5.5 0 0 1 1 14V2a.5.5 0 0 1 .053-.224l.5-1a.5.5 0 0 1 .367-.27m.217 1.338L2 2.118v11.764l.137.274.51-.51a.5.5 0 0 1 .707 0l.646.647.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.509.509.137-.274V2.118l-.137-.274-.51.51a.5.5 0 0 1-.707 0L12 1.707l-.646.647a.5.5 0 0 1-.708 0L10 1.707l-.646.647a.5.5 0 0 1-.708 0L8 1.707l-.646.647a.5.5 0 0 1-.708 0L6 1.707l-.646.647a.5.5 0 0 1-.708 0L4 1.707l-.646.647a.5.5 0 0 1-.708 0z"/>
                                    <path d="M3 4.5a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5m8-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            Belum ada data transaksi yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Semua Modal wajib berada DI LUAR tag <table> --}}
@foreach ($transaksis as $transaksi)
    @php
        $txId = $transaksi->id_transaksi ?? $transaksi->id;
        $kodeTransaksi = $transaksi->no_transaksi ?: ('K-' . str_pad($txId, 4, '0', STR_PAD_LEFT));
        $statusRaw = strtolower($transaksi->status_pengerjaan ?? 'menunggu');
        $isGratis = (bool) $transaksi->klaim_voucher;
        $metodeRaw = strtolower($transaksi->metode_pembayaran ?? ($isGratis ? 'voucher' : 'tunai'));
        $labelMetode = match ($metodeRaw) {
            'qris' => 'QRIS',
            'transfer' => 'Transfer',
            'voucher' => 'Voucher',
            default => 'Tunai',
        };

        $jenisRaw = strtolower($transaksi->pelanggan?->jenis_kendaraan ?? '');
        $hargaPaket = $jenisRaw === 'mobil'
            ? ($transaksi->paket?->harga_mobil ?? 0)
            : ($transaksi->paket?->harga_motor ?? 0);
        $tarif = $transaksi->harga_satuan ?? ($hargaPaket > 0 ? $hargaPaket : ($transaksi->total_bayar ?? 0));
        $potongan = $isGratis ? $tarif : 0;

        $waktuLengkap = $transaksi->created_at
            ? $transaksi->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y · H:i') . ' WIB'
            : '-';
        $waktuRingkas = $transaksi->created_at
            ? $transaksi->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i')
            : '-';
        $waktuUpdate = $transaksi->updated_at
            ? $transaksi->updated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H:i')
            : '-';

        $noAntrean = $transaksi->no_antrean;
        $stepMenunggu = true;
        $stepDicuci = in_array($statusRaw, ['dicuci', 'selesai'], true);
        $stepSelesai = $statusRaw === 'selesai';

        $statusLabel = match ($statusRaw) {
            'dicuci' => 'Dicuci',
            'selesai' => 'Selesai',
            default => 'Menunggu',
        };
        $statusPillClass = match ($statusRaw) {
            'dicuci' => 'kinclong-pill-dicuci',
            'selesai' => 'kinclong-pill-selesai',
            default => 'kinclong-pill-menunggu',
        };

        $perubahan = (int) ($transaksi->voucher_perubahan ?? 0);
        $mutasiTampil = $perubahan > 0
            ? '+' . $perubahan
            : ($perubahan < 0 ? '−' . abs($perubahan) : '0');
        $sisaVoucher = $transaksi->sisa_voucher ?? ($transaksi->pelanggan?->jumlah_voucher ?? 0);
    @endphp

    <div
        class="modal fade"
        id="detailTransaksi{{ $txId }}"
        tabindex="-1"
        aria-labelledby="detailTransaksiLabel{{ $txId }}"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered kinclong-modal-wide">
            <div class="modal-content border-0 shadow-lg rounded-4 kinclong-modal-bg">
                <div class="modal-header border-0 px-4 pt-3 pb-1">
                    <h6 class="modal-title fw-semibold text-secondary mb-0" id="detailTransaksiLabel{{ $txId }}">
                        Detail Transaksi
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-md-4 pt-2 pb-4">
                    <div class="row g-3 align-items-stretch">
                        {{-- Kolom Kiri: Rincian Transaksi --}}
                        <div class="col-lg-7">
                            <div class="kinclong-receipt-card">
                                <div class="text-center">
                                    <div class="d-inline-flex align-items-center gap-2 mb-2">
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle kinclong-receipt-logo">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 16a6 6 0 0 0 6-6c0-1.655-1.122-2.904-2.432-4.362C10.254 4.176 8.75 2.503 8 0c0 0-6 5.686-6 10a6 6 0 0 0 6 6"/>
                                            </svg>
                                        </span>
                                        <span class="fs-5 fw-bold text-dark">Kinclong<span class="text-primary">.id</span></span>
                                    </div>
                                    <div class="text-muted small">{{ $waktuLengkap }}</div>
                                    <div class="fs-3 fw-bold text-dark mt-1">{{ $kodeTransaksi }}</div>
                                    @if ($isGratis)
                                        <span class="kinclong-status-pill kinclong-pill-selesai mt-2">
                                            Cuci gratis
                                        </span>
                                    @endif
                                </div>

                                <div class="kinclong-dashed"></div>

                                <div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Petugas</span>
                                        <span class="kinclong-detail-value">Admin</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Pelanggan</span>
                                        <span class="kinclong-detail-value">{{ $transaksi->pelanggan?->nama_pelanggan ?? '-' }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Kendaraan</span>
                                        <span class="kinclong-detail-value">{{ ucfirst($transaksi->pelanggan?->jenis_kendaraan ?? '-') }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Tipe kendaraan</span>
                                        <span class="kinclong-detail-value">{{ $transaksi->pelanggan?->tipe_kendaraan ?: '-' }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Nomor polisi</span>
                                        <span class="kinclong-detail-value">{{ $transaksi->pelanggan?->no_plat ?? '-' }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Paket cuci</span>
                                        <span class="kinclong-detail-value">{{ $transaksi->paket?->nama_paket ?? '-' }}</span>
                                    </div>
                                    @if ($statusRaw !== 'selesai' && $noAntrean)
                                        <div class="kinclong-detail-row">
                                            <span class="kinclong-detail-label">Nomor antrean</span>
                                            <span class="kinclong-detail-value">#{{ $noAntrean }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="kinclong-dashed"></div>

                                <div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Tarif</span>
                                        <span class="kinclong-detail-value">Rp{{ number_format($tarif, 0, ',', '.') }}</span>
                                    </div>
                                    @if ($isGratis)
                                        <div class="kinclong-detail-row">
                                            <span class="kinclong-detail-label">Potongan voucher</span>
                                            <span class="kinclong-detail-value text-success">&minus;Rp{{ number_format($potongan, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    <div class="kinclong-detail-row mt-2 pt-1">
                                        <span class="fw-bold text-dark fs-6">Total bayar</span>
                                        <span class="fw-bold text-dark fs-5">Rp{{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Metode</span>
                                        <span class="kinclong-detail-value">{{ $labelMetode }}</span>
                                    </div>
                                    @if ($metodeRaw === 'tunai' && $transaksi->uang_diterima !== null)
                                        <div class="kinclong-detail-row">
                                            <span class="kinclong-detail-label">Uang diterima</span>
                                            <span class="kinclong-detail-value">Rp{{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="kinclong-detail-row">
                                            <span class="kinclong-detail-label">Kembalian</span>
                                            <span class="kinclong-detail-value text-success">Rp{{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="kinclong-dashed"></div>

                                <div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">{{ $isGratis ? 'Voucher ditukar' : 'Poin voucher' }}</span>
                                        <span class="kinclong-detail-value">{{ $mutasiTampil }}</span>
                                    </div>
                                    <div class="kinclong-detail-row">
                                        <span class="kinclong-detail-label">Sisa voucher</span>
                                        <span class="kinclong-detail-value">{{ $sisaVoucher }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Status Cucian --}}
                        <div class="col-lg-5">
                            <div class="kinclong-status-card d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="fw-bold text-dark mb-0">Status cucian</h5>
                                        <span class="kinclong-status-pill {{ $statusPillClass }}">
                                            <span class="kinclong-status-dot"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <div class="mt-2">
                                        <div class="kinclong-timeline-item {{ $stepMenunggu ? 'is-done' : 'is-pending' }}">
                                            <span class="kinclong-timeline-dot"></span>
                                            <div class="kinclong-timeline-title fw-bold text-dark">Menunggu</div>
                                            <div class="text-muted small">{{ $waktuRingkas }}</div>
                                        </div>

                                        <div class="kinclong-timeline-item {{ $stepDicuci ? 'is-done' : 'is-pending' }}">
                                            <span class="kinclong-timeline-dot"></span>
                                            <div class="kinclong-timeline-title fw-bold">Dicuci</div>
                                            <div class="text-muted small">
                                                @if ($statusRaw === 'dicuci')
                                                    Sedang diproses
                                                @elseif ($statusRaw === 'selesai')
                                                    Sudah diproses
                                                @else
                                                    Menunggu giliran
                                                @endif
                                            </div>
                                        </div>

                                        <div class="kinclong-timeline-item {{ $stepSelesai ? 'is-active' : 'is-pending' }}">
                                            <span class="kinclong-timeline-dot"></span>
                                            <div class="kinclong-timeline-title fw-bold">Selesai</div>
                                            <div class="text-muted small">
                                                {{ $stepSelesai ? $waktuUpdate : 'Belum selesai' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    @if ($statusRaw === 'selesai')
                                        <div class="rounded-3 px-3 py-3 small fw-semibold d-flex align-items-center gap-2 kinclong-pill-selesai">
                                            <span>&#10003;</span>
                                            <span>Kendaraan siap diambil.</span>
                                        </div>
                                    @elseif ($statusRaw === 'dicuci')
                                        <div class="rounded-3 px-3 py-3 small fw-semibold d-flex align-items-center gap-2 kinclong-pill-dicuci">
                                            <span>&#8226;</span>
                                            <span>Kendaraan sedang dicuci.</span>
                                        </div>
                                    @else
                                        <div class="rounded-3 px-3 py-3 small fw-semibold d-flex align-items-center gap-2 kinclong-pill-menunggu">
                                            <span>&#8226;</span>
                                            <span>Kendaraan menunggu giliran{{ $noAntrean ? " (#{$noAntrean})" : '' }}.</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection