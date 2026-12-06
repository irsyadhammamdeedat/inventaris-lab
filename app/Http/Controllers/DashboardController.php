<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Borrowing;
use App\Models\Mutation;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total seluruh stok barang
        $totalBarang = Item::sum('jumlah');

        // Menghitung jumlah kategori
        $totalKategori = Category::count();

        // Menghitung transaksi peminjaman yang masih aktif
        $totalPeminjaman = Borrowing::where(
            'status',
            'Dipinjam'
        )->count();

        // Menghitung jumlah mutasi
        $totalMutasi = Mutation::count();

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalPeminjaman',
            'totalMutasi'
        ));
    }
}
