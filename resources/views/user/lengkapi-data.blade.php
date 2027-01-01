<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Kendaraan - Kinclong.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kinclong.css') }}">
</head>
<body class="theme-kinclong d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="card border-0 p-4 rounded-4" style="width: 100%; max-width: 460px;">
        <h4 class="text-center text-primary fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}!</h4>
        <p class="text-center text-muted mb-4">Lengkapi data kendaraan Anda sebelum masuk ke dashboard.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lengkapi-data.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" class="form-select" required>
                    <option value="">-- Pilih Jenis Kendaraan --</option>
                    <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                    <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="tipe_kendaraan" class="form-label">Tipe Kendaraan</label>
                <input
                    type="text"
                    id="tipe_kendaraan"
                    name="tipe_kendaraan"
                    class="form-control"
                    maxlength="100"
                    placeholder="Contoh: Toyota Avanza / Honda Vario 125"
                    value="{{ old('tipe_kendaraan') }}"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    class="form-control"
                    maxlength="20"
                    placeholder="Contoh: 081234567890"
                    value="{{ old('no_hp') }}"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="no_plat" class="form-label">Nomor Plat Kendaraan</label>
                <input
                    type="text"
                    id="no_plat"
                    name="no_plat"
                    class="form-control text-uppercase"
                    maxlength="20"
                    placeholder="Contoh: B 1234 ABC"
                    value="{{ old('no_plat') }}"
                    required
                >
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan & Masuk Dashboard</button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="text-center mt-3">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">Logout</button>
        </form>
    </div>
</body>
</html>