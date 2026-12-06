<?php
namespace App\Http\Controllers;
use App\Models\{Item,Category,Location}; use Illuminate\Http\Request;
class ItemController extends Controller {
 public function index(){return view('items.index',['rows'=>Item::with(['category','location'])->latest()->get(),'categories'=>Category::all(),'locations'=>Location::all()]);}
 public function store(Request $r){$d=$r->validate(['code'=>'required|unique:items,code|max:50','name'=>'required|max:150','category_id'=>'required|exists:categories,id','location_id'=>'required|exists:locations,id','quantity'=>'required|integer|min:0','condition'=>'required|in:baik,rusak ringan,rusak berat','description'=>'nullable|max:1000']);$d['available_quantity']=$d['quantity'];Item::create($d);return back()->with('success','Barang ditambahkan.');}
 public function update(Request $r,Item $item){$d=$r->validate(['code'=>'required|max:50|unique:items,code,'.$item->id,'name'=>'required|max:150','category_id'=>'required|exists:categories,id','location_id'=>'required|exists:locations,id','quantity'=>'required|integer|min:0','condition'=>'required|in:baik,rusak ringan,rusak berat','description'=>'nullable|max:1000']);$borrowed=$item->quantity-$item->available_quantity;if($d['quantity']<$borrowed)return back()->with('error','Jumlah tidak boleh lebih kecil dari barang yang sedang dipinjam.');$d['available_quantity']=$d['quantity']-$borrowed;$item->update($d);return back()->with('success','Barang diperbarui.');}
 public function destroy(Item $item){if($item->loanDetails()->exists())return back()->with('error','Barang memiliki riwayat peminjaman.');$item->delete();return back()->with('success','Barang dihapus.');}
}
