<?php
namespace App\Http\Controllers;
use App\Models\Location; use Illuminate\Http\Request;
class LocationController extends Controller {
 public function index(){return view('locations.index',['rows'=>Location::withCount('items')->latest()->get()]);}
 public function store(Request $r){Location::create($r->validate(['name'=>'required|max:100','description'=>'nullable|max:255']));return back()->with('success','Lokasi ditambahkan.');}
 public function update(Request $r,Location $location){$location->update($r->validate(['name'=>'required|max:100','description'=>'nullable|max:255']));return back()->with('success','Lokasi diperbarui.');}
 public function destroy(Location $location){if($location->items()->exists())return back()->with('error','Lokasi masih digunakan barang.');$location->delete();return back()->with('success','Lokasi dihapus.');}
}
