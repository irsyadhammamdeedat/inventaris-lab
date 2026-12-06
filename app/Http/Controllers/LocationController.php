<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    // Menampilkan semua lokasi
    public function index()
    {
        $locations = Location::latest()->get();

        return view('lokasi.index', compact('locations'));
    }

    // Form tambah lokasi
    public function create()
    {
        return view('lokasi.create');
    }

    // Menyimpan lokasi
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'gedung' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Location::create($request->only([
            'nama_lokasi',
            'gedung',
            'keterangan',
        ]));

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Form edit lokasi
    public function edit($id)
    {
        $location = Location::findOrFail($id);

        return view('lokasi.edit', compact('location'));
    }

    // Memperbarui lokasi
    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'gedung' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $location->update($request->only([
            'nama_lokasi',
            'gedung',
            'keterangan',
        ]));

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    // Menghapus lokasi
    public function destroy($id)
    {
        $location = Location::findOrFail($id);

        $location->delete();

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
