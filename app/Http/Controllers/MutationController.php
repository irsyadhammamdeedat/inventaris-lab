<?php

namespace App\Http\Controllers;

use App\Models\Mutation;
use App\Models\Item;
use App\Models\Location;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MutationController extends Controller
{
    // Menampilkan riwayat mutasi
    public function index()
    {
        $mutations = Mutation::with([
            'item',
            'sourceLocation',
            'destinationLocation',
            'destinationItem',
        ])->latest()->get();

        return view('mutasi.index', compact('mutations'));
    }

    // Form tambah mutasi
    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();
        $locations = Location::orderBy('nama_lokasi')->get();

        return view('mutasi.create', compact(
            'items',
            'locations'
        ));
    }

    // Menyimpan mutasi
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'destination_location_id' => 'required|exists:locations,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_mutasi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $item = Item::whereKey($request->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $sourceLocationId = $item->location_id;
            $destinationLocationId = $request->destination_location_id;

            if ($sourceLocationId == $destinationLocationId) {
                throw ValidationException::withMessages([
                    'destination_location_id' =>
                        'Lokasi tujuan harus berbeda dari lokasi asal.',
                ]);
            }

            // Barang yang sedang dipinjam tidak boleh dimutasi
            $jumlahDipinjam = Borrowing::where('item_id', $item->id)
                ->where('status', 'Dipinjam')
                ->sum('jumlah');

            $stokTersedia = $item->jumlah - $jumlahDipinjam;

            if ($request->jumlah > $stokTersedia) {
                throw ValidationException::withMessages([
                    'jumlah' =>
                        'Stok tersedia untuk mutasi hanya ' .
                        $stokTersedia . ' unit.',
                ]);
            }

            // Catat riwayat mutasi
            $mutation = Mutation::create([
                'item_id' => $item->id,
                'source_location_id' => $sourceLocationId,
                'destination_location_id' => $destinationLocationId,
                'jumlah' => $request->jumlah,
                'tanggal_mutasi' => $request->tanggal_mutasi,
                'keterangan' => $request->keterangan,
            ]);

            // Jika semua stok dipindahkan dan tidak ada yang dipinjam,
            // cukup ubah lokasi barang.
            if (
                $request->jumlah == $item->jumlah &&
                $jumlahDipinjam == 0
            ) {
                $item->update([
                    'location_id' => $destinationLocationId,
                ]);
            } else {
                // Mutasi sebagian: kurangi stok asal
                $item->decrement('jumlah', $request->jumlah);

                // Buat data barang baru di lokasi tujuan
                $destinationItem = Item::create([
                    'kode_barang' => 'MUT-' . $mutation->id,
                    'nama_barang' => $item->nama_barang,
                    'category_id' => $item->category_id,
                    'location_id' => $destinationLocationId,
                    'jumlah' => $request->jumlah,
                    'kondisi' => $item->kondisi,
                    'tanggal_masuk' => $item->tanggal_masuk,
                    'keterangan' => $item->keterangan,
                ]);

                $mutation->update([
                    'destination_item_id' => $destinationItem->id,
                ]);
            }
        });

        return redirect()->route('mutasi.index')
            ->with('success', 'Mutasi barang berhasil dicatat.');
    }
}
