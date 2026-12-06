<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Menampilkan data peminjaman
    public function index()
    {
        $borrowings = Borrowing::with('item')
            ->latest()
            ->get();

        return view('peminjaman.index', compact('borrowings'));
    }

    // Form tambah peminjaman
    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();

        return view('peminjaman.create', compact('items'));
    }

    // Menyimpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'nama_peminjam' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $item = Item::whereKey($request->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlahDipinjam = Borrowing::where('item_id', $item->id)
                ->where('status', 'Dipinjam')
                ->sum('jumlah');

            $stokTersedia = $item->jumlah - $jumlahDipinjam;

            if ($request->jumlah > $stokTersedia) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Stok tersedia hanya ' . $stokTersedia . ' unit.',
                ]);
            }

            Borrowing::create([
                'item_id' => $item->id,
                'nama_peminjam' => $request->nama_peminjam,
                'jumlah' => $request->jumlah,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_rencana_kembali' => $request->tanggal_rencana_kembali,
                'status' => 'Dipinjam',
                'keterangan' => $request->keterangan,
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    // Proses pengembalian barang
    public function returnItem($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status === 'Dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Barang ini sudah dikembalikan.');
        }

        $borrowing->update([
            'status' => 'Dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Barang berhasil dikembalikan.');
    }
}
