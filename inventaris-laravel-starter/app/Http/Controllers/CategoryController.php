<?php
namespace App\Http\Controllers;
use App\Models\Category; use Illuminate\Http\Request;
class CategoryController extends Controller {
 public function index(){return view('categories.index',['rows'=>Category::withCount('items')->latest()->get()]);}
 public function store(Request $r){$d=$r->validate(['name'=>'required|max:100','description'=>'nullable|max:255']);Category::create($d);return back()->with('success','Kategori ditambahkan.');}
 public function update(Request $r,Category $category){$d=$r->validate(['name'=>'required|max:100','description'=>'nullable|max:255']);$category->update($d);return back()->with('success','Kategori diperbarui.');}
 public function destroy(Category $category){if($category->items()->exists())return back()->with('error','Kategori masih digunakan barang.');$category->delete();return back()->with('success','Kategori dihapus.');}
}
