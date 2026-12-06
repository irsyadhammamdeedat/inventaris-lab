
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #e5e7eb; }
    </style>
</head>
<body>

<h2>LAPORAN DATA INVENTARIS BARANG</h2>
<p>Sistem Informasi Inventaris Laboratorium</p>
<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Total</th>
            <th>Dipinjam</th>
            <th>Tersedia</th>
            <th>Kondisi</th>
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
                <td>{{ $item->jumlah_dipinjam }}</td>
                <td>{{ $item->stok_tersedia }}</td>
                <td>{{ $item->kondisi }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada data barang.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
