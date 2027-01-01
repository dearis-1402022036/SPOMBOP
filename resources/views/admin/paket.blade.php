@extends('layouts.admin')

@section('title', 'Paket Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Paket Layanan</h3>
        <p class="text-muted mb-0">Kelola daftar paket cuci, harga motor, dan harga mobil yang tampil di halaman pelanggan.</p>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#tambahPaketModal">
        + Tambah Paket
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 6%;" class="ps-4">No</th>
                    <th style="width: 26%;">Nama Paket</th>
                    <th style="width: 17%;">Harga Motor</th>
                    <th style="width: 17%;">Harga Mobil</th>
                    <th style="width: 14%;">Digunakan</th>
                    <th style="width: 20%;" class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $index => $paket)
                    @php
                        $sudahDipakai = $paket->transaksi_count > 0;
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $paket->nama_paket }}</td>
                        <td class="text-nowrap">Rp{{ number_format($paket->harga_motor, 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp{{ number_format($paket->harga_mobil, 0, ',', '.') }}</td>
                        <td class="text-nowrap">
                            @if ($sudahDipakai)
                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-1">
                                    {{ $paket->transaksi_count }} transaksi
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1">
                                    Belum dipakai
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary me-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editPaketModal{{ $paket->id_paket }}"
                            >
                                Edit
                            </button>

                            @if ($sudahDipakai)
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    disabled
                                    title="Paket tidak bisa dihapus karena sudah dipakai pada transaksi"
                                >
                                    Hapus
                                </button>
                            @else
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusPaketModal{{ $paket->id_paket }}"
                                >
                                    Hapus
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada paket layanan. Klik tombol <strong>+ Tambah Paket</strong> untuk mulai menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Paket --}}
<div class="modal fade" id="tambahPaketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Paket Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tambahNamaPaket">Nama Paket</label>
                        <input
                            type="text"
                            id="tambahNamaPaket"
                            name="nama_paket"
                            class="form-control"
                            maxlength="100"
                            placeholder="Contoh: Cuci Wax Kilap"
                            required
                        >
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tambahHargaMotor">Harga Motor</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                id="tambahHargaMotor"
                                name="harga_motor"
                                class="form-control"
                                min="0"
                                step="1"
                                placeholder="Contoh: 20000"
                                required
                            >
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold" for="tambahHargaMobil">Harga Mobil</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                id="tambahHargaMobil"
                                name="harga_mobil"
                                class="form-control"
                                min="0"
                                step="1"
                                placeholder="Contoh: 55000"
                                required
                            >
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit & Hapus per Paket (di luar <table>) --}}
@foreach ($pakets as $paket)
    <div class="modal fade" id="editPaketModal{{ $paket->id_paket }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('admin.paket.update', $paket->id_paket) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Paket Layanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="editNama{{ $paket->id_paket }}">Nama Paket</label>
                            <input
                                type="text"
                                id="editNama{{ $paket->id_paket }}"
                                name="nama_paket"
                                class="form-control"
                                maxlength="100"
                                value="{{ $paket->nama_paket }}"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="editMotor{{ $paket->id_paket }}">Harga Motor</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="editMotor{{ $paket->id_paket }}"
                                    name="harga_motor"
                                    class="form-control"
                                    min="0"
                                    step="1"
                                    value="{{ $paket->harga_motor }}"
                                    required
                                >
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold" for="editMobil{{ $paket->id_paket }}">Harga Mobil</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="editMobil{{ $paket->id_paket }}"
                                    name="harga_mobil"
                                    class="form-control"
                                    min="0"
                                    step="1"
                                    value="{{ $paket->harga_mobil }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($paket->transaksi_count === 0)
        <div class="modal fade" id="hapusPaketModal{{ $paket->id_paket }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('admin.paket.destroy', $paket->id_paket) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Hapus Paket Layanan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">
                                Yakin ingin menghapus paket <strong>{{ $paket->nama_paket }}</strong>? Tindakan ini tidak bisa dibatalkan.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger fw-semibold px-4">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection