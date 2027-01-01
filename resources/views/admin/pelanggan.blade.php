@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
    <div class="mb-3">
        <h4 class="fw-bold mb-0">Data Pelanggan</h4>
        <small class="text-muted">Daftar semua pelanggan yang sudah mendaftar di web (meskipun belum memilih paket cuci).</small>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tipe Kendaraan</th>
                        <th>No. Plat</th>
                        <th>No. HP</th>
                        <th>Jumlah Transaksi</th>
                        <th>Poin Voucher</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $p->nama_pelanggan }}</td>
                            <td>
                                <span class="badge {{ strtolower($p->jenis_kendaraan) === 'motor' ? 'badge-motor' : 'badge-mobil' }}">
                                    {{ ucfirst($p->jenis_kendaraan ?: '-') }}
                                </span>
                            </td>
                            <td>{{ $p->tipe_kendaraan ?: '-' }}</td>
                            <td class="fw-semibold text-nowrap">{{ $p->no_plat }}</td>
                            <td class="text-nowrap">{{ $p->no_hp }}</td>
                            <td>{{ $p->transaksi_count }}x</td>
                            <td class="text-nowrap">{{ $p->jumlah_voucher }} / 5</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada pelanggan yang mendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection