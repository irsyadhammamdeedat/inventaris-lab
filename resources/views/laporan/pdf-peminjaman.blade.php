
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #e5e7eb; }
    </style>
</head>
<body>

<h2>LAPORAN PEMINJAMAN BARANG</h2>
<p>Sistem Informasi Inventaris Laboratorium</p>
<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Rencana Kembali</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($borrowings as $borrowing)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $borrowing->nama_peminjam }}</td>
                <td>{{ $borrowing->item->kode_barang }}</td>
                <td>{{ $borrowing->item->nama_barang }}</td>
                <td>{{ $borrowing->jumlah }}</td>
                <td>{{ $borrowing->tanggal_pinjam }}</td>
                <td>{{ $borrowing->tanggal_rencana_kembali ?? '-' }}</td>
                <td>{{ $borrowing->tanggal_kembali ?? '-' }}</td>
                <td>{{ $borrowing->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada data peminjaman.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
