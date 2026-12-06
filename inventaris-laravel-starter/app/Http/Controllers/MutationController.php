<?php
namespace App\Http\Controllers;
use App\Models\{Mutation,Item,Location}; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class MutationController extends Controller {
 public function index(){return view('mutations.index',['rows'=>Mutation::with(['item','fromLocation','toLocation','user'])->latest()->get(),'items'=>Item::with('location')->get(),'locations'=>Location::all()]);}
 public function store(Request $r){$d=$r->validate(['item_id'=>'required|exists:items,id','to_location_id'=>'required|exists:locations,id|different:from_location_id','mutation_date'=>'required|date','notes'=>'nullable|max:500']);$item=Item::findOrFail($d['item_id']);if($item->location_id==$d['to_location_id'])return back()->with('error','Lokasi tujuan sama dengan lokasi saat ini.');DB::transaction(function()use($item,$d){$from=$item->location_id;$item->update(['location_id'=>$d['to_location_id']]);Mutation::create(['item_id'=>$item->id,'from_location_id'=>$from,'to_location_id'=>$d['to_location_id'],'quantity'=>$item->quantity,'mutation_date'=>$d['mutation_date'],'notes'=>$d['notes']??null,'user_id'=>auth()->id()]);});return back()->with('success','Mutasi lokasi barang berhasil dicatat.');}
}
