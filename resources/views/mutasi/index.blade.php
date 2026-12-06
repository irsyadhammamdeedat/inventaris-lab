
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mutasi Barang</title>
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
                <a href="{{ route('mutasi.index') }}" class="list-group-item active">Mutasi Barang</a>
                <a href="{{ url('/laporan') }}" class="list-group-item">Laporan</a>
            </div>
        </div>

        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Mutasi Barang</h2>

                <a href="{{ route('mutasi.create') }}" class="btn btn-primary">
                    + Tambah Mutasi
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Lokasi Asal</th>
                                    <th>Lokasi Tujuan</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Mutasi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($mutations as $mutation)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $mutation->item->kode_barang }}</td>
                                        <td>{{ $mutation->item->nama_barang }}</td>
                                        <td>{{ $mutation->sourceLocation->nama_lokasi }}</td>
                                        <td>{{ $mutation->destinationLocation->nama_lokasi }}</td>
                                        <td>{{ $mutation->jumlah }}</td>
                                        <td>{{ $mutation->tanggal_mutasi }}</td>
                                        <td>{{ $mutation->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Belum ada riwayat mutasi barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
