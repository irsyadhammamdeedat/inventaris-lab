
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem Inventaris Lab</a>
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
                <a href="{{ route('barang.index') }}" class="list-group-item active">Data Barang</a>
                <a href="{{ url('/peminjaman') }}" class="list-group-item">Peminjaman</a>
                <a href="{{ url('/mutasi') }}" class="list-group-item">Mutasi Barang</a>
                <a href="{{ url('/laporan') }}" class="list-group-item">Laporan</a>
            </div>
        </div>

        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Data Barang</h2>
                <a href="{{ route('barang.create') }}" class="btn btn-primary">
                    + Tambah Barang
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode_barang }}</td>
                                        <td>{{ $item->nama_barang }}</td>
                                        <td>{{ $item->category->nama_kategori }}</td>
                                        <td>{{ $item->location->nama_lokasi }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>{{ $item->kondisi }}</td>
                                        <td>
                                            <a href="{{ route('barang.edit', $item->id) }}"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('barang.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Belum ada data barang.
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
