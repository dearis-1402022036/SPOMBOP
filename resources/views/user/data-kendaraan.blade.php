@extends('layouts.user')
@section('title', 'Data Kendaraan - Kinclong.id')

@section('content')
    @php
        $jenisAktif = strtolower($pelanggan->jenis_kendaraan);
        $labelJenis = ucfirst($jenisAktif);
        $jenisLainLabel = $jenisAktif === 'mobil' ? 'Motor' : 'Mobil';
        $placeholderTipe = $jenisAktif === 'mobil' ? 'Contoh: Toyota Avanza' : 'Contoh: Honda Vario 160';
        $placeholderPlat = $jenisAktif === 'mobil' ? 'Contoh: E 2027 PRB' : 'Contoh: E 1234 XYZ';

        $punyaTransaksiAktif = isset($transaksiAktif) && $transaksiAktif !== null;
        $kodeAktif = $punyaTransaksiAktif
            ? ($transaksiAktif->no_transaksi ?: ('K-' . str_pad($transaksiAktif->getKey(), 4, '0', STR_PAD_LEFT)))
            : null;
        $statusAktif = $punyaTransaksiAktif ? strtolower(trim($transaksiAktif->status_pengerjaan ?? '')) : '';
    @endphp

    <div class="mb-4">
        <h3 class="fw-bold mb-1 kinclong-page-title">Data Kendaraan</h3>
        <p class="mb-0 kinclong-page-subtitle">
            Kelola tipe {{ strtolower($labelJenis) }}, nomor plat, dan nomor HP terdaftar.
            Jika ingin mencuci <strong>{{ $jenisLainLabel }}</strong>, silakan buat akun baru khusus {{ strtolower($jenisLainLabel) }}.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->has('kendaraan'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first('kendaraan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($punyaTransaksiAktif)
        <div class="alert alert-warning border-0 shadow-sm small mb-4">
            Data kendaraan dikunci sementara karena transaksi <strong>{{ $kodeAktif }}</strong>
            ({{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}) masih aktif.
            Ubah data kendaraan kembali setelah status diubah menjadi <strong>Selesai</strong>.
        </div>
    @endif

    {{-- Data Kendaraan Aktif (di atas tabel) --}}
    <div class="card stat-card-kinclong p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="stat-card-label d-flex align-items-center gap-2 mb-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                        <circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>
                    </svg>
                    <span>Data Kendaraan Aktif</span>
                </div>
                <h3 class="fw-bold mb-1">
                    {{ $pelanggan->tipe_kendaraan ?: '-' }} &middot; {{ $pelanggan->no_plat }}
                </h3>
                <div class="stat-card-sub">
                    Jenis: {{ $labelJenis }} &middot; No. HP: {{ $pelanggan->no_hp }}
                </div>
            </div>
            <div class="flex-shrink-0">
                @if ($punyaTransaksiAktif)
                    <span class="kinclong-status-pill {{ $statusAktif === 'dicuci' ? 'kinclong-pill-dicuci' : 'kinclong-pill-menunggu' }}">
                        <span class="kinclong-status-dot"></span>{{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}
                    </span>
                @else
                    <span class="kinclong-status-pill kinclong-pill-selesai">
                        <span class="kinclong-status-dot"></span>Aktif
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabel Data Kendaraan (gaya sama dengan halaman Paket Layanan admin, hanya tombol Edit Data) --}}
    <div class="kinclong-card overflow-hidden">
        <div class="table-responsive">
            <table class="table kinclong-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Tipe {{ $labelJenis }}</th>
                        <th>No. Plat</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <span class="badge {{ $jenisAktif === 'mobil' ? 'badge-mobil' : 'badge-motor' }}">
                                {{ $labelJenis }}
                            </span>
                        </td>
                        <td class="fw-semibold">{{ $pelanggan->tipe_kendaraan ?: '-' }}</td>
                        <td class="text-nowrap">{{ $pelanggan->no_plat }}</td>
                        <td class="text-nowrap">{{ $pelanggan->no_hp }}</td>
                        <td>
                            @if ($punyaTransaksiAktif)
                                <span class="kinclong-status-pill {{ $statusAktif === 'dicuci' ? 'kinclong-pill-dicuci' : 'kinclong-pill-menunggu' }}">
                                    <span class="kinclong-status-dot"></span>{{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}
                                </span>
                            @else
                                <span class="kinclong-status-pill kinclong-pill-selesai">
                                    <span class="kinclong-status-dot"></span>Aktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($punyaTransaksiAktif)
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled>
                                    Edit Data
                                </button>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal" data-bs-target="#editKendaraanModal">
                                    Edit Data
                                </button>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Pop-up Edit Data Kendaraan (tanpa pilihan ubah Mobil/Motor) --}}
    @unless ($punyaTransaksiAktif)
        <div class="modal fade" id="editKendaraanModal" tabindex="-1" aria-labelledby="editKendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('user.kendaraan.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="editKendaraanModalLabel">Edit Data Kendaraan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jenis Kendaraan</label>
                                <input type="text" class="form-control bg-light" value="{{ $labelJenis }}" disabled readonly>
                                <div class="form-text">
                                    Terkunci sesuai pendaftaran awal. Untuk mencuci <strong>{{ $jenisLainLabel }}</strong>, buat akun baru khusus {{ strtolower($jenisLainLabel) }}.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="tipe_kendaraan" class="form-label fw-semibold">Tipe / Merk {{ $labelJenis }}</label>
                                <input type="text" class="form-control @error('tipe_kendaraan') is-invalid @enderror"
                                       id="tipe_kendaraan" name="tipe_kendaraan"
                                       placeholder="{{ $placeholderTipe }}"
                                       value="{{ old('tipe_kendaraan', $pelanggan->tipe_kendaraan) }}" required>
                                @error('tipe_kendaraan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="no_plat" class="form-label fw-semibold">Nomor Plat</label>
                                <input type="text" class="form-control text-uppercase @error('no_plat') is-invalid @enderror"
                                       id="no_plat" name="no_plat"
                                       placeholder="{{ $placeholderPlat }}"
                                       value="{{ old('no_plat', $pelanggan->no_plat) }}" required>
                                @error('no_plat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                       id="no_hp" name="no_hp"
                                       placeholder="Contoh: 083112275293"
                                       value="{{ old('no_hp', $pelanggan->no_hp) }}" required>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
    @endunless
@endsection

@push('scripts')
    @if (!$punyaTransaksiAktif && $errors->hasAny(['tipe_kendaraan', 'no_plat', 'no_hp']))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('editKendaraanModal');
                if (modalEl) {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
@endpush