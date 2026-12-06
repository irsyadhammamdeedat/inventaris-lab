
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Inventaris Lab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">

        <div class="d-flex align-items-center">
            <span class="navbar-brand mb-0">
                Sistem Inventaris Lab
            </span>

            <span class="badge bg-light text-primary ms-2">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        <div class="d-flex align-items-center">

            <span class="text-white me-3">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container-fluid mt-4">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2">
            <div class="list-group">

                <a href="{{ route('dashboard') }}"
                   class="list-group-item list-group-item-action active">
                    Dashboard
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="list-group-item list-group-item-action">
                    Kategori Barang
                </a>

                <a href="{{ route('lokasi.index') }}"
                   class="list-group-item list-group-item-action">
                    Lokasi Barang
                </a>

                <a href="{{ route('barang.index') }}"
                   class="list-group-item list-group-item-action">
                    Data Barang
                </a>

                <a href="{{ route('peminjaman.index') }}"
                   class="list-group-item list-group-item-action">
                    Peminjaman
                </a>

                <a href="{{ route('mutasi.index') }}"
                   class="list-group-item list-group-item-action">
                    Mutasi Barang
                </a>

                <a href="{{ route('laporan.index') }}"
                   class="list-group-item list-group-item-action">
                    Laporan
                </a>

                <!-- Menu khusus Admin -->
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}"
                       class="list-group-item list-group-item-action">
                        Manajemen Pengguna
                    </a>
                @endif

            </div>
        </div>

        <!-- Konten Dashboard -->
        <div class="col-md-10">

            <h3>Dashboard</h3>

            <div class="mb-3">
                <h5>
                    Selamat datang,
                    {{ auth()->user()->name }}!
                </h5>

                <p class="text-muted mb-0">
                    Anda login sebagai
                    <strong>
                        {{ ucfirst(auth()->user()->role) }}
                    </strong>.
                </p>
            </div>

            <!-- Statistik Dashboard -->
            <div class="row mt-4">

                <!-- Total Barang -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Total Barang</h6>
                            <h2>{{ $totalBarang }}</h2>
                        </div>
                    </div>
                </div>

                <!-- Total Kategori -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Kategori</h6>
                            <h2>{{ $totalKategori }}</h2>
                        </div>
                    </div>
                </div>

                <!-- Peminjaman Aktif -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Peminjaman Aktif</h6>
                            <h2>{{ $totalPeminjaman }}</h2>
                        </div>
                    </div>
                </div>

                <!-- Total Mutasi -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Mutasi Barang</h6>
                            <h2>{{ $totalMutasi }}</h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Informasi Sistem -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">

                    <h5>Informasi Sistem</h5>

                    <p class="mb-0">
                        Sistem ini digunakan untuk mengelola
                        inventaris barang kampus atau laboratorium,
                        termasuk data barang, peminjaman,
                        pengembalian, dan laporan.
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
