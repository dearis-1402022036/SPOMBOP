@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')
    <div class="mb-3">
        <h4 class="fw-bold mb-0">Data Transaksi</h4>
        <small class="text-muted">Klik tombol Detail untuk melihat jenis kendaraan, plat, nomor HP, paket layanan, harga, dan nomor antrean.</small>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Paket Layanan</th>
                        <th>Total Harga</th>
                        <th>Status Pengerjaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $trx)
                        @php
                            $posisi = $trx->no_antrean;
                            $status = strtolower(trim($trx->status_pengerjaan ?? ''));
                            $labelJenis = ucfirst($trx->pelanggan->jenis_kendaraan ?? '-');
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $trx->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td>{{ $trx->paket->nama_paket ?? '-' }}</td>
                            <td class="fw-semibold">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                @if ($status === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu Antrean ({{ $labelJenis }} Ke-{{ $posisi }})</span>
                                @elseif ($status === 'dicuci')
                                    <span class="badge bg-primary">Sedang Dicuci ({{ $labelJenis }} Ke-{{ $posisi }})</span>
                                @elseif ($status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $trx->status_pengerjaan ?: 'Kosong' }}</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal{{ $trx->getKey() }}">
                                    Detail
                                </button>
                            </td>
                        </tr>

                        {{-- Modal Detail Transaksi --}}
                        <div class="modal fade" id="detailModal{{ $trx->getKey() }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-sm table-borderless mb-0">
                                            <tr>
                                                <td class="text-muted" style="width: 45%;">Nama Pelanggan</td>
                                                <td class="fw-semibold">{{ $trx->pelanggan->nama_pelanggan ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Jenis Kendaraan</td>
                                                <td>{{ $labelJenis }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Nomor Plat</td>
                                                <td class="fw-semibold">{{ $trx->pelanggan->no_plat ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Nomor HP</td>
                                                <td>{{ $trx->pelanggan->no_hp ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Paket Layanan</td>
                                                <td class="fw-semibold">{{ $trx->paket->nama_paket ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Waktu Masuk</td>
                                                <td>{{ $trx->created_at ? $trx->created_at->format('d/m/Y H:i') . ' WIB' : '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Nomor Antrean</td>
                                                <td class="fw-semibold">
                                                    {{ $posisi ? 'Antrean ' . $labelJenis . ' ke-' . $posisi : 'Selesai (tidak dalam antrean)' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Harga Paket</td>
                                                <td>Rp {{ number_format($trx->harga_satuan, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Klaim Voucher Gratis</td>
                                                <td>{{ $trx->klaim_voucher ? 'Ya (Gratis)' : 'Tidak' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Total Bayar</td>
                                                <td class="fw-bold text-primary">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Status Pengerjaan</td>
                                                <td>
                                                    @if ($status === 'menunggu')
                                                        Menunggu Antrean
                                                    @elseif ($status === 'dicuci')
                                                        Sedang Dicuci
                                                    @elseif ($status === 'selesai')
                                                        Selesai
                                                    @else
                                                        {{ $trx->status_pengerjaan ?: 'Kosong' }}
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection