
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peminjaman Barang</title>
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
                <a href="{{ route('peminjaman.index') }}" class="list-group-item active">Peminjaman</a>
                <a href="{{ url('/mutasi') }}" class="list-group-item">Mutasi Barang</a>
                <a href="{{ url('/laporan') }}" class="list-group-item">Laporan</a>
            </div>
        </div>

        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Peminjaman Barang</h2>

                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                    + Tambah Peminjaman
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
                                    <th>Nama Peminjam</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Rencana Kembali</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($borrowings as $borrowing)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $borrowing->nama_peminjam }}</td>
                                        <td>{{ $borrowing->item->nama_barang }}</td>
                                        <td>{{ $borrowing->jumlah }}</td>
                                        <td>{{ $borrowing->tanggal_pinjam }}</td>
                                        <td>{{ $borrowing->tanggal_rencana_kembali ?? '-' }}</td>
                                        <td>{{ $borrowing->tanggal_kembali ?? '-' }}</td>
                                        <td>
                                            @if($borrowing->status === 'Dipinjam')
                                                <span class="badge bg-warning text-dark">
                                                    Dipinjam
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    Dikembalikan
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($borrowing->status === 'Dipinjam')
                                                <form action="{{ route('peminjaman.return', $borrowing->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Konfirmasi barang sudah dikembalikan?')">
                                                    @csrf
                                                    <button class="btn btn-success btn-sm">
                                                        Pengembalian
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Belum ada data peminjaman.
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
