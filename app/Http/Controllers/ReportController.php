<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrowing;
use App\Models\Mutation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Halaman utama laporan
    public function index()
    {
        $totalBarang = Item::sum('jumlah');

        $totalJenisBarang = Item::count();

        $totalDipinjam = Borrowing::where('status', 'Dipinjam')
            ->sum('jumlah');

        $totalMutasi = Mutation::count();

        return view('laporan.index', compact(
            'totalBarang',
            'totalJenisBarang',
            'totalDipinjam',
            'totalMutasi'
        ));
    }

    // Cetak laporan inventaris
    public function inventoryPdf()
    {
        $items = Item::with(['category', 'location'])
            ->orderBy('nama_barang')
            ->get();

        foreach ($items as $item) {
            $item->jumlah_dipinjam = Borrowing::where('item_id', $item->id)
                ->where('status', 'Dipinjam')
                ->sum('jumlah');

            $item->stok_tersedia = max(
                0,
                $item->jumlah - $item->jumlah_dipinjam
            );
        }

        $pdf = Pdf::loadView('laporan.pdf-inventaris', compact('items'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris.pdf');
    }

    // Cetak laporan peminjaman
    public function borrowingPdf()
    {
        $borrowings = Borrowing::with('item')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('laporan.pdf-peminjaman', compact('borrowings'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman.pdf');
    }

    // Cetak laporan mutasi
    public function mutationPdf()
    {
        $mutations = Mutation::with([
            'item',
            'sourceLocation',
            'destinationLocation',
        ])->latest()->get();

        $pdf = Pdf::loadView('laporan.pdf-mutasi', compact('mutations'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-mutasi.pdf');
    }
}
