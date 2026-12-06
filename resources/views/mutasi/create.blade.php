
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mutasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        Sistem Inventaris Lab
    </a>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Form Mutasi Barang
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mutasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Barang</label>
                    <select name="item_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>

                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_barang }} -
                                {{ $item->nama_barang }} |
                                Lokasi: {{ $item->location->nama_lokasi }} |
                                Total: {{ $item->jumlah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Tujuan</label>
                    <select name="destination_location_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi Tujuan --</option>

                        @foreach($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('destination_location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->nama_lokasi }}
                                @if($location->gedung)
                                    - {{ $location->gedung }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Dipindahkan</label>
                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           value="{{ old('jumlah', 1) }}"
                           min="1"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mutasi</label>
                    <input type="date"
                           name="tanggal_mutasi"
                           class="form-control"
                           value="{{ old('tanggal_mutasi', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3">{{ old('keterangan') }}</textarea>
                </div>

                <button class="btn btn-primary">Simpan Mutasi</button>

                <a href="{{ route('mutasi.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
