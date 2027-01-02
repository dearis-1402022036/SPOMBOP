@extends('layouts.user')
@section('title', 'Jenis Layanan - Kinclong.id')

@section('content')
    @php
        $jenisAktif = strtolower($pelanggan->jenis_kendaraan);
        $labelJenis = ucfirst($jenisAktif);
        $punyaTransaksiAktif = isset($transaksiAktif) && $transaksiAktif !== null;
        $kodeAktif = $punyaTransaksiAktif
            ? ($transaksiAktif->no_transaksi ?: ('K-' . str_pad($transaksiAktif->getKey(), 4, '0', STR_PAD_LEFT)))
            : null;
        $statusAktif = $punyaTransaksiAktif ? strtolower(trim($transaksiAktif->status_pengerjaan ?? '')) : '';

        $poinVoucher = (int) $pelanggan->jumlah_voucher;
        $targetVoucher = 5;
        $segmenTerisi = min(max(0, $poinVoucher), $targetVoucher);
        $siapKlaim = $poinVoucher >= $targetVoucher;
    @endphp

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

    <div class="mb-4">
        <h3 class="fw-bold mb-1 kinclong-page-title">Jenis Layanan — Khusus {{ $labelJenis }}</h3>
        <p class="mb-2 kinclong-page-subtitle">
            Kendaraan aktif saat ini: <strong>{{ $labelJenis }}</strong>
            ({{ $pelanggan->tipe_kendaraan ?: '-' }} &middot; {{ $pelanggan->no_plat }}).
            <a href="{{ route('user.kendaraan.edit') }}" class="text-decoration-none fw-semibold">Ganti di Data Kendaraan</a>
        </p>
        <div class="d-flex flex-wrap gap-2 small">
            <span class="badge rounded-pill {{ $jumlahAntreanMobil === 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }}">
                Spot Cuci Mobil: {{ $jumlahAntreanMobil === 0 ? 'Kosong (Langsung Dicuci)' : $jumlahAntreanMobil . ' antrean' }}
            </span>
            <span class="badge rounded-pill {{ $jumlahAntreanMotor === 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }}">
                Spot Cuci Motor: {{ $jumlahAntreanMotor === 0 ? 'Kosong (Langsung Dicuci)' : $jumlahAntreanMotor . ' antrean' }}
            </span>
        </div>
    </div>

    @if ($punyaTransaksiAktif)
        <div class="alert alert-warning border-0 shadow-sm small mb-4">
            Kendaraan Anda (<strong>{{ $pelanggan->no_plat }}</strong>) masih dalam proses transaksi
            <strong>{{ $kodeAktif }}</strong> — <strong>{{ $transaksiAktif->paket->nama_paket ?? '-' }}</strong>
            ({{ $statusAktif === 'dicuci' ? 'Sedang Dicuci' : 'Menunggu Antrean' }}).
            Pemesanan baru dibuka kembali setelah status berubah menjadi <strong>Selesai</strong>.
        </div>
    @endif

    <div class="row g-3" id="daftarLayanan">
        @forelse ($pakets as $paket)
            @php
                $paketKey = $paket->getKey();
                $hargaCard = $jenisAktif === 'mobil' ? $paket->harga_mobil : $paket->harga_motor;
                $bisaDipesan = !$punyaTransaksiAktif;
            @endphp
            <div class="col-md-4">
                <div class="card border-0 p-4 h-100 d-flex flex-column justify-content-between {{ $bisaDipesan ? 'paket-card' : 'paket-card-disabled' }}"
                     @if ($bisaDipesan)
                         data-bs-toggle="modal" data-bs-target="#bayarModal{{ $paketKey }}"
                     @endif>
                    <div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge {{ $jenisAktif === 'mobil' ? 'badge-mobil' : 'badge-motor' }}">
                                Khusus {{ $labelJenis }}
                            </span>
                            <span class="badge bg-primary-subtle text-primary">Sesuai Kendaraan Anda</span>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $paket->nama_paket }}</h5>
                        <h4 class="text-primary fw-bold mb-3">
                            Rp {{ number_format($hargaCard, 0, ',', '.') }}
                        </h4>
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
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada paket layanan yang tersedia saat ini.</div>
            </div>
        @endforelse
    </div>

    {{-- Modal hanya dirender jika tidak ada transaksi aktif --}}
    @unless ($punyaTransaksiAktif)
        @foreach ($pakets as $paket)
            @php
                $paketKey = $paket->getKey();
                $harga = (int) ($jenisAktif === 'mobil' ? $paket->harga_mobil : $paket->harga_motor);
                $isOldPaket = (string) old('id_paket') === (string) $paketKey;
                $selectedMetode = $isOldPaket ? old('metode_pembayaran', '') : '';
                $oldUang = $isOldPaket ? old('uang_diterima') : '';
                $oldVoucher = $isOldPaket && old('klaim_voucher');
            @endphp

            <div class="modal fade" id="bayarModal{{ $paketKey }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <form action="{{ route('user.booking.store') }}" method="POST"
                              class="js-booking-form"
                              data-harga="{{ $harga }}"
                              data-voucher="{{ $poinVoucher }}">
                            @csrf
                            <input type="hidden" name="id_paket" value="{{ $paketKey }}">

                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Ringkasan pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between py-1">
                                        <span class="text-muted">Pelanggan</span>
                                        <span class="fw-medium">{{ auth()->user()->name }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between gap-2 py-1">
                                        <span class="text-muted">Kendaraan</span>
                                        <span class="text-end">{{ $labelJenis }}{{ $pelanggan->tipe_kendaraan ? ' - ' . $pelanggan->tipe_kendaraan : '' }} ({{ $pelanggan->no_plat }})</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-1">
                                        <span class="text-muted">Paket</span>
                                        <span class="fw-semibold">{{ $paket->nama_paket }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-1">
                                        <span class="text-muted">Tarif {{ $labelJenis }}</span>
                                        <span class="fw-bold text-primary">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                {{-- Kotak Voucher pelanggan (5 segmen) --}}
                                <div class="voucher-box mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2 voucher-title">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 aria-hidden="true">
                                                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                                                <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                                            </svg>
                                            <span>Voucher pelanggan</span>
                                        </div>
                                        <span class="badge {{ $siapKlaim ? 'text-bg-success' : 'text-bg-primary' }}">
                                            {{ $poinVoucher }} / {{ $targetVoucher }}
                                        </span>
                                    </div>

                                    <div class="voucher-bars">
                                        @for ($i = 1; $i <= $targetVoucher; $i++)
                                            <span class="voucher-seg {{ $i <= $segmenTerisi ? ($siapKlaim ? 'ready' : 'filled') : '' }}"></span>
                                        @endfor
                                    </div>

                                    <div class="small text-secondary">
                                        Tukar 5 voucher untuk satu kali cuci gratis.
                                    </div>

                                    @if ($siapKlaim)
                                        <div class="form-check mt-2 pt-2 border-top">
                                            <input class="form-check-input js-klaim-voucher" type="checkbox"
                                                   name="klaim_voucher" value="1"
                                                   id="voucher{{ $paketKey }}"
                                                   {{ $oldVoucher ? 'checked' : '' }}>
                                            <label class="form-check-label text-success fw-semibold" for="voucher{{ $paketKey }}">
                                                Gunakan 5 poin voucher (Gratis 1x cuci)
                                            </label>
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-between py-2 border-bottom mb-3">
                                    <span class="fw-medium">Sisa voucher</span>
                                    <span class="fw-semibold js-sisa-voucher">{{ $poinVoucher }}</span>
                                </div>

                                @if ($jumlahAntreanAktif === 0)
                                    <div class="alert alert-success py-2 small mb-3">
                                        Spot cuci <strong>{{ $labelJenis }}</strong> sedang <strong>kosong</strong>. Setelah klik <strong>Bayar</strong>, kendaraan Anda langsung <strong>Sedang Dicuci ({{ $labelJenis }} Ke-1)</strong>.
                                    </div>
                                @else
                                    <div class="alert alert-warning py-2 small mb-3">
                                        Saat ini ada <strong>{{ $jumlahAntreanAktif }} {{ $jenisAktif }}</strong> di antrean Spot {{ $labelJenis }}. Setelah klik <strong>Bayar</strong>, Anda masuk <strong>Antrean {{ $labelJenis }} ke-{{ $jumlahAntreanAktif + 1 }} (Menunggu Antrean)</strong>.
                                    </div>
                                @endif

                                {{-- Pilihan Metode Pembayaran (disembunyikan saat klaim voucher) --}}
                                <div class="js-payment-box mb-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="metode{{ $paketKey }}">Metode pembayaran</label>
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
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.js-booking-form').forEach(function (form) {
            const harga = parseInt(form.dataset.harga || '0', 10);
            const voucherAwal = parseInt(form.dataset.voucher || '0', 10);
            const voucherCheck = form.querySelector('.js-klaim-voucher');
            const sisaVoucherEl = form.querySelector('.js-sisa-voucher');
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

                if (sisaVoucherEl) {
                    sisaVoucherEl.textContent = pakaiVoucher ? Math.max(0, voucherAwal - 5) : voucherAwal;
                }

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
@endpush