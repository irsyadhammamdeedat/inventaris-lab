
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Barang</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #e5e7eb; }
    </style>
</head>
<body>

<h2>LAPORAN MUTASI BARANG</h2>
<p>Sistem Informasi Inventaris Laboratorium</p>
<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
    <thead>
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
                <td colspan="8">Belum ada data mutasi.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
