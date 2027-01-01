@extends('layouts.admin')

@section('title', 'Antrean Cuci')

@section('content')
    @php
        $motorAktif = $antreans->filter(fn($item) => in_array(strtolower(trim($item->status_pengerjaan ?? '')), ['dicuci', 'menunggu'], true) && strtolower($item->pelanggan?->jenis_kendaraan ?? '') === 'motor');
        $mobilAktif = $antreans->filter(fn($item) => in_array(strtolower(trim($item->status_pengerjaan ?? '')), ['dicuci', 'menunggu'], true) && strtolower($item->pelanggan?->jenis_kendaraan ?? '') === 'mobil');
        $motorDicuci = $motorAktif->filter(fn($item) => strtolower(trim($item->status_pengerjaan ?? '')) === 'dicuci');
        $mobilDicuci = $mobilAktif->filter(fn($item) => strtolower(trim($item->status_pengerjaan ?? '')) === 'dicuci');
    @endphp

    <div class="mb-3">
        <h4 class="fw-bold mb-0">Antrean Cuci (2 Spot Terpisah)</h4>
        <small class="text-muted">Motor dan Mobil punya spot &amp; nomor antrean masing-masing. Saat salah satu spot kosong, pesanan baru untuk jenis itu langsung Sedang Dicuci.</small>
    </div>

    {{-- Ringkasan Kondisi 2 Spot --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold">Spot Cuci Motor</span>
                    <span class="badge bg-info text-dark">{{ $motorAktif->count() }} antrean aktif</span>
                </div>
                @if ($motorDicuci->isNotEmpty())
                    <div class="small text-primary fw-semibold">
                        Sedang dicuci:
                        {{ $motorDicuci->map(fn($x) => ($x->pelanggan?->nama_pelanggan ?? '-') . ' (' . ($x->pelanggan?->tipe_kendaraan ? $x->pelanggan->tipe_kendaraan . ' - ' : '') . ($x->pelanggan?->no_plat ?? '-') . ')')->implode(', ') }}
                    </div>
                @elseif ($motorAktif->isNotEmpty())
                    <div class="small text-warning fw-semibold">Spot kosong — ada motor menunggu diproses admin.</div>
                @else
                    <div class="small text-success fw-semibold">Kosong — siap langsung mencuci.</div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold">Spot Cuci Mobil</span>
                    <span class="badge bg-dark">{{ $mobilAktif->count() }} antrean aktif</span>
                </div>
                @if ($mobilDicuci->isNotEmpty())
                    <div class="small text-primary fw-semibold">
                        Sedang dicuci:
                        {{ $mobilDicuci->map(fn($x) => ($x->pelanggan?->nama_pelanggan ?? '-') . ' (' . ($x->pelanggan?->tipe_kendaraan ? $x->pelanggan->tipe_kendaraan . ' - ' : '') . ($x->pelanggan?->no_plat ?? '-') . ')')->implode(', ') }}
                    </div>
                @elseif ($mobilAktif->isNotEmpty())
                    <div class="small text-warning fw-semibold">Spot kosong — ada mobil menunggu diproses admin.</div>
                @else
                    <div class="small text-success fw-semibold">Kosong — siap langsung mencuci.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Antrean Ke</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan &amp; Plat</th>
                        <th>Paket Layanan</th>
                        <th>Pembayaran</th>
                        <th>Status Antrean</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antreans as $a)
                        @php
                            $txId = $a->id_transaksi ?? $a->getKey();
                            $kodeTransaksi = $a->no_transaksi ?: ('K-' . str_pad($txId, 4, '0', STR_PAD_LEFT));
                            $waktuMasuk = $a->created_at
                                ? $a->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                                : '-';

                            $posisi = $a->no_antrean;
                            $status = strtolower(trim($a->status_pengerjaan ?? ''));
                            $jenis = strtolower($a->pelanggan?->jenis_kendaraan ?? '');
                            $badgeClass = $jenis === 'motor' ? 'bg-info text-dark' : 'bg-dark';

                            $isGratis = (bool) $a->klaim_voucher;
                            $metodeRaw = strtolower($a->metode_pembayaran ?? ($isGratis ? 'voucher' : 'tunai'));
                            $labelMetode = match ($metodeRaw) {
                                'qris' => 'QRIS',
                                'transfer' => 'Transfer',
                                'voucher' => 'Voucher',
                                default => 'Tunai',
                            };
                            $badgeMetode = match ($metodeRaw) {
                                'qris' => 'bg-info-subtle text-info-emphasis',
                                'transfer' => 'bg-primary-subtle text-primary-emphasis',
                                'voucher' => 'bg-success-subtle text-success-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis',
                            };
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="fw-bold text-primary">{{ $kodeTransaksi }}</div>
                                <div class="small text-muted">{{ $waktuMasuk }}</div>
                            </td>
                            <td class="text-nowrap">
                                @if ($posisi && $status !== 'selesai')
                                    <span class="badge {{ $badgeClass }} fs-6">{{ ucfirst($jenis ?: '-') }} Ke-{{ $posisi }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $a->pelanggan?->nama_pelanggan ?? '-' }}</td>
                            <td>
                                {{ ucfirst($jenis ?: '-') }}
                                @if ($a->pelanggan?->tipe_kendaraan)
                                    <span class="text-muted">&middot; {{ $a->pelanggan->tipe_kendaraan }}</span>
                                @endif
                                <div class="small text-muted text-nowrap">{{ $a->pelanggan?->no_plat ?? '-' }}</div>
                            </td>
                            <td>{{ $a->paket?->nama_paket ?? '-' }}</td>
                            <td class="text-nowrap">
                                <span class="badge rounded-pill {{ $badgeMetode }} px-2 py-1 fw-semibold">
                                    {{ $labelMetode }}
                                </span>
                                <div class="small text-muted mt-1">
                                    Rp{{ number_format($a->total_bayar ?? 0, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                @if ($status === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu Antrean</span>
                                @elseif ($status === 'dicuci')
                                    <span class="badge bg-primary">Sedang Dicuci</span>
                                @elseif ($status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $a->status_pengerjaan ?: 'Kosong' }}</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.antrean.status', $a->getKey()) }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <select name="status_pengerjaan" class="form-select form-select-sm" style="min-width: 165px;">
                                        <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Antrean</option>
                                        <option value="dicuci" {{ $status === 'dicuci' ? 'selected' : '' }}>Sedang Dicuci</option>
                                        <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada antrean cuci.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection