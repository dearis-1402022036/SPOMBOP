<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Kinclong.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kinclong.css') }}">
</head>
<body class="theme-kinclong">
    @php
        $labelJenis = ucfirst($pelanggan->jenis_kendaraan);
        $punyaTransaksiAktif = isset($transaksiAktif) && $transaksiAktif !== null;
        $kodeAktif = $punyaTransaksiAktif
            ? ($transaksiAktif->no_transaksi ?: ('K-' . str_pad($transaksiAktif->getKey(), 4, '0', STR_PAD_LEFT)))
            : null;
        $statusAktif = $punyaTransaksiAktif ? strtolower(trim($transaksiAktif->status_pengerjaan ?? '')) : '';
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-kinclong sticky-top py-3">
        <div class="container">
            <a class="navbar-brand brand-title" href="{{ route('user.dashboard') }}">Kinclong.id</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-logout ms-0">Logout</button>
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
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Info Kendaraan, Voucher & Kondisi Spot Kendaraan User --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 p-4 h-100">
                    <h6 class="fw-bold text-muted mb-2">Data Kendaraan Anda</h6>
                    <p class="mb-1"><strong>Jenis:</strong> {{ $labelJenis }}</p>
                    <p class="mb-1"><strong>Tipe:</strong> {{ $pelanggan->tipe_kendaraan ?: '-' }}</p>
                    <p class="mb-1"><strong>No. Plat:</strong> {{ $pelanggan->no_plat }}</p>
                    <p class="mb-0"><strong>No. HP:</strong> {{ $pelanggan->no_hp }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 p-4 h-100">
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
                <div class="card border-0 p-4 h-100">
                    <h6 class="fw-bold text-muted mb-2">Spot Cuci {{ $labelJenis }}</h6>
                    @if ($punyaTransaksiAktif)
                        <h4 class="{{ $statusAktif === 'dicuci' ? 'text-primary' : 'text-warning' }} fw-bold mb-1">
                            {{ $jumlahAntreanAktif }} {{ $labelJenis }}
                        </h4>
                        <p class="text-muted small mb-0">
                            Pesanan Anda ({{ $kodeAktif }})
                            @if ($transaksiAktif->no_antrean)
                                berada di Antrean {{ $labelJenis }} ke-{{ $transaksiAktif->no_antrean }}
                            @endif
                            — {{ $statusAktif === 'dicuci' ? 'sedang dicuci' : 'menunggu antrean' }}.
                        </p>
                    @elseif ($jumlahAntreanAktif === 0)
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
            <h5 class="fw-bold mb-0 kinclong-page-title">Pilih Layanan Cuci — Khusus {{ $labelJenis }}</h5>
            @if ($punyaTransaksiAktif)
                <small class="kinclong-page-subtitle">Pemesanan baru dibuka kembali setelah transaksi aktif selesai.</small>
            @else
                <small class="kinclong-page-subtitle">Klik salah satu layanan untuk melihat rincian harga dan melakukan pembayaran.</small>
            @endif
        </div>

        @if ($punyaTransaksiAktif)
            <div class="alert alert-warning border-0 shadow-sm small mb-3">
                Kendaraan Anda (<strong>{{ $pelanggan->no_plat }}</strong>) masih dalam proses transaksi
                <strong>{{ $kodeAktif }}</strong> — <strong>{{ $transaksiAktif->paket->nama_paket ?? '-' }}</strong>
                ({{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}).
                Tunggu hingga admin mengubah status menjadi <strong>Selesai</strong> sebelum membuat pesanan baru.
            </div>
        @endif

        <div class="row g-3 mb-5">
            @foreach ($pakets as $paket)
                @php
                    $harga = strtolower($pelanggan->jenis_kendaraan) === 'mobil' ? $paket->harga_mobil : $paket->harga_motor;
                @endphp
                <div class="col-md-4">
                    <div class="card border-0 p-4 h-100 d-flex flex-column justify-content-between {{ $punyaTransaksiAktif ? 'opacity-75' : 'paket-card' }}"
                         @unless ($punyaTransaksiAktif)
                             data-bs-toggle="modal" data-bs-target="#bayarModal{{ $paket->getKey() }}"
                         @endunless>
                        <div>
                            <span class="badge bg-info text-dark mb-2">Khusus {{ $labelJenis }}</span>
                            <h5 class="fw-bold mb-2">{{ $paket->nama_paket }}</h5>
                            <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($harga, 0, ',', '.') }}</h4>
                        </div>
                        @if ($punyaTransaksiAktif)
                            <button type="button" class="btn btn-secondary w-100" disabled>
                                {{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean Selesai' }}
                            </button>
                        @else
                            <button type="button" class="btn btn-outline-primary w-100">Pilih Layanan</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Riwayat & Status Antrean User --}}
        <h5 class="fw-bold mb-3 kinclong-page-title">Riwayat &amp; Status Antrean Anda</h5>
        <div class="card border-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Transaksi</th>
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
                                $kodeTransaksi = $r->no_transaksi ?: ('K-' . str_pad($r->getKey(), 4, '0', STR_PAD_LEFT));
                                $posisi = $r->no_antrean;
                                $status = strtolower(trim($r->status_pengerjaan ?? ''));
                                $metodeRaw = strtolower($r->metode_pembayaran ?? ($r->klaim_voucher ? 'voucher' : 'tunai'));
                                $labelMetode = match ($metodeRaw) {
                                    'qris' => 'QRIS',
                                    'transfer' => 'Transfer',
                                    'voucher' => 'Voucher',
                                    default => 'Tunai',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold text-primary text-nowrap">{{ $kodeTransaksi }}</td>
                                <td>
                                    @if ($posisi)
                                        <span class="badge bg-dark fs-6">{{ $labelJenis }} Ke-{{ $posisi }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $r->paket->nama_paket ?? '-' }}</td>
                                <td class="text-nowrap">
                                    {{ $r->created_at ? $r->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="text-nowrap">
                                    @if ($r->klaim_voucher)
                                        <div class="text-success fw-semibold">Gratis (Voucher)</div>
                                    @else
                                        <div class="fw-semibold">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</div>
                                        <div class="small text-muted">
                                            {{ $labelMetode }}
                                            @if ($metodeRaw === 'tunai' && $r->kembalian !== null && $r->kembalian > 0)
                                                &middot; Kembali Rp {{ number_format($r->kembalian, 0, ',', '.') }}
                                            @endif
                                        </div>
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada antrean. Pilih layanan di atas untuk mulai cuci.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal hanya dirender jika tidak ada transaksi aktif --}}
    @unless ($punyaTransaksiAktif)
        @foreach ($pakets as $paket)
            @php
                $paketKey = $paket->getKey();
                $harga = (int) (strtolower($pelanggan->jenis_kendaraan) === 'mobil' ? $paket->harga_mobil : $paket->harga_motor);
                $isOldPaket = (string) old('id_paket') === (string) $paketKey;
                $selectedMetode = $isOldPaket ? old('metode_pembayaran', '') : '';
                $oldUang = $isOldPaket ? old('uang_diterima') : '';
                $oldVoucher = $isOldPaket && old('klaim_voucher');
            @endphp

            <div class="modal fade" id="bayarModal{{ $paketKey }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <form action="{{ route('user.booking.store') }}" method="POST"
                              class="js-booking-form" data-harga="{{ $harga }}">
                            @csrf
                            <input type="hidden" name="id_paket" value="{{ $paketKey }}">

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
                                    <div class="d-flex justify-content-between gap-2 mb-1">
                                        <span class="text-muted">Kendaraan</span>
                                        <span class="text-end">{{ $labelJenis }}{{ $pelanggan->tipe_kendaraan ? ' - ' . $pelanggan->tipe_kendaraan : '' }} ({{ $pelanggan->no_plat }})</span>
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
                                        <input class="form-check-input js-klaim-voucher" type="checkbox"
                                               name="klaim_voucher" value="1"
                                               id="voucher{{ $paketKey }}"
                                               {{ $oldVoucher ? 'checked' : '' }}>
                                        <label class="form-check-label text-success fw-semibold" for="voucher{{ $paketKey }}">
                                            Gunakan 5 poin voucher (Gratis 1x cuci)
                                        </label>
                                    </div>
                                @endif

                                {{-- Pilihan Metode Pembayaran (otomatis disembunyikan jika klaim voucher) --}}
                                <div class="js-payment-box mb-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="metode{{ $paketKey }}">Metode Pembayaran</label>
                                        <select name="metode_pembayaran" id="metode{{ $paketKey }}"
                                                class="form-select js-metode-select" required>
                                            <option value="" {{ $selectedMetode === '' ? 'selected' : '' }}>--- Metode Pembayaran ---</option>
                                            <option value="tunai" {{ $selectedMetode === 'tunai' ? 'selected' : '' }}>Tunai</option>
                                            <option value="transfer" {{ $selectedMetode === 'transfer' ? 'selected' : '' }}>Transfer</option>
                                            <option value="qris" {{ $selectedMetode === 'qris' ? 'selected' : '' }}>QRIS</option>
                                        </select>
                                    </div>

                                    <div class="js-tunai-box d-none">
                                        <label class="form-label fw-semibold" for="uang{{ $paketKey }}">Uang Diterima</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="uang_diterima" id="uang{{ $paketKey }}"
                                                   class="form-control js-uang-input"
                                                   inputmode="numeric" min="0" step="1"
                                                   placeholder="Contoh: 100000"
                                                   value="{{ $oldUang }}">
                                            <button type="button" class="btn btn-outline-secondary js-uang-pas">Uang Pas</button>
                                        </div>
                                        <div class="form-text fw-semibold mt-1 js-kembalian-info"></div>
                                    </div>

                                    <div class="alert alert-info py-2 small mb-0 d-none js-nontunai-info">
                                        Metode ini hanya sebagai label pencatatan transaksi (tanpa barcode). Setelah klik <strong>Bayar</strong>, pesanan langsung tercatat lunas.
                                    </div>
                                </div>

                                <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Total Bayar</span>
                                    <span class="fs-5 fw-bold text-primary js-total-display">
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
    @endunless

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.js-booking-form').forEach(function (form) {
            const harga = parseInt(form.dataset.harga || '0', 10);
            const voucherCheck = form.querySelector('.js-klaim-voucher');
            const paymentBox = form.querySelector('.js-payment-box');
            const metodeSelect = form.querySelector('.js-metode-select');
            const tunaiBox = form.querySelector('.js-tunai-box');
            const nonTunaiInfo = form.querySelector('.js-nontunai-info');
            const uangInput = form.querySelector('.js-uang-input');
            const btnUangPas = form.querySelector('.js-uang-pas');
            const kembalianInfo = form.querySelector('.js-kembalian-info');
            const totalDisplay = form.querySelector('.js-total-display');

            function formatRupiah(angka) {
                return 'Rp ' + angka.toLocaleString('id-ID');
            }

            function updateKembalian() {
                const raw = uangInput.value.trim();
                if (raw === '') {
                    kembalianInfo.textContent = '';
                    kembalianInfo.className = 'form-text fw-semibold mt-1 js-kembalian-info';
                    return;
                }

                const uang = parseInt(raw, 10);
                if (isNaN(uang)) {
                    kembalianInfo.textContent = '';
                    return;
                }

                const selisih = uang - harga;
                if (selisih >= 0) {
                    kembalianInfo.className = 'form-text fw-semibold text-success mt-1 js-kembalian-info';
                    kembalianInfo.textContent = 'Kembalian: ' + formatRupiah(selisih);
                } else {
                    kembalianInfo.className = 'form-text fw-semibold text-danger mt-1 js-kembalian-info';
                    kembalianInfo.textContent = 'Uang kurang: ' + formatRupiah(Math.abs(selisih));
                }
            }

            function syncFormState() {
                const pakaiVoucher = Boolean(voucherCheck && voucherCheck.checked);

                if (pakaiVoucher) {
                    totalDisplay.textContent = 'Rp 0 (Gratis Voucher)';
                    paymentBox.classList.add('d-none');
                    metodeSelect.required = false;
                    metodeSelect.disabled = true;
                    uangInput.required = false;
                    uangInput.disabled = true;
                    uangInput.value = '';
                    updateKembalian();
                    return;
                }

                totalDisplay.textContent = formatRupiah(harga);
                paymentBox.classList.remove('d-none');
                metodeSelect.disabled = false;
                metodeSelect.required = true;

                const metode = metodeSelect.value;
                if (metode === 'tunai') {
                    tunaiBox.classList.remove('d-none');
                    nonTunaiInfo.classList.add('d-none');
                    uangInput.disabled = false;
                    uangInput.required = true;
                    updateKembalian();
                } else if (metode === 'transfer' || metode === 'qris') {
                    tunaiBox.classList.add('d-none');
                    nonTunaiInfo.classList.remove('d-none');
                    uangInput.required = false;
                    uangInput.disabled = true;
                    uangInput.value = '';
                    updateKembalian();
                } else {
                    tunaiBox.classList.add('d-none');
                    nonTunaiInfo.classList.add('d-none');
                    uangInput.required = false;
                    uangInput.disabled = true;
                    uangInput.value = '';
                    updateKembalian();
                }
            }

            if (voucherCheck) {
                voucherCheck.addEventListener('change', syncFormState);
            }

            metodeSelect.addEventListener('change', syncFormState);
            uangInput.addEventListener('input', updateKembalian);

            if (btnUangPas) {
                btnUangPas.addEventListener('click', function () {
                    uangInput.value = harga;
                    updateKembalian();
                });
            }

            form.addEventListener('submit', function (e) {
                const pakaiVoucher = Boolean(voucherCheck && voucherCheck.checked);
                if (!pakaiVoucher && metodeSelect.value === 'tunai') {
                    const raw = uangInput.value.trim();
                    const uang = parseInt(raw || '0', 10);
                    if (raw === '' || isNaN(uang) || uang < harga) {
                        e.preventDefault();
                        if (raw === '') {
                            kembalianInfo.className = 'form-text fw-semibold text-danger mt-1 js-kembalian-info';
                            kembalianInfo.textContent = 'Masukkan nominal uang diterima terlebih dahulu.';
                        } else {
                            updateKembalian();
                        }
                        uangInput.focus();
                    }
                }
            });

            const modalEl = form.closest('.modal');
            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', function () {
                    if (voucherCheck) {
                        voucherCheck.checked = false;
                    }
                    metodeSelect.value = '';
                    uangInput.value = '';
                    syncFormState();
                });
            }

            syncFormState();
        });
    </script>

    @if ($errors->any() && old('id_paket'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('bayarModal{{ old("id_paket") }}');
                if (modalEl) {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
</body>
</html>