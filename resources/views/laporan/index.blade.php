
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        Sistem Inventaris Lab
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-light">Logout</button>
    </form>
</nav>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-2">
            <div class="list-group">
                <a href="{{ route('dashboard') }}" class="list-group-item">Dashboard</a>
                <a href="{{ route('kategori.index') }}" class="list-group-item">Kategori Barang</a>
                <a href="{{ route('lokasi.index') }}" class="list-group-item">Lokasi Barang</a>
                <a href="{{ route('barang.index') }}" class="list-group-item">Data Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="list-group-item">Peminjaman</a>
                <a href="{{ route('mutasi.index') }}" class="list-group-item">Mutasi Barang</a>
                <a href="{{ route('laporan.index') }}" class="list-group-item active">Laporan</a>
            </div>
        </div>

        <div class="col-md-10">
            <h2 class="mb-3">Laporan Inventaris</h2>

            <p class="text-muted">
                Rekap data inventaris, peminjaman, dan mutasi barang.
            </p>

            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Total Unit Barang</h6>
                            <h2>{{ $totalBarang }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Jenis Barang</h6>
                            <h2>{{ $totalJenisBarang }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Unit Sedang Dipinjam</h6>
                            <h2>{{ $totalDipinjam }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Total Riwayat Mutasi</h6>
                            <h2>{{ $totalMutasi }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5>Laporan Inventaris</h5>
                            <p class="text-muted">
                                Daftar barang, kategori, lokasi, jumlah,
                                kondisi, dan stok tersedia.
                            </p>

                            <a href="{{ route('laporan.inventaris.pdf') }}"
                               class="btn btn-primary">
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5>Laporan Peminjaman</h5>
                            <p class="text-muted">
                                Riwayat peminjaman dan pengembalian barang.
                            </p>

                            <a href="{{ route('laporan.peminjaman.pdf') }}"
                               class="btn btn-primary">
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5>Laporan Mutasi</h5>
                            <p class="text-muted">
                                Riwayat perpindahan barang antar lokasi.
                            </p>

                            <a href="{{ route('laporan.mutasi.pdf') }}"
                               class="btn btn-primary">
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
