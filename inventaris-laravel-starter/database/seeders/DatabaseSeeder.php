<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\{User,Category,Location,Item}; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run():void{
User::updateOrCreate(['email'=>'admin@kampus.test'],['name'=>'Administrator','password'=>Hash::make('password'),'role'=>'admin']);
User::updateOrCreate(['email'=>'laboran@kampus.test'],['name'=>'Laboran','password'=>Hash::make('password'),'role'=>'laboran']);
User::updateOrCreate(['email'=>'peminjam@kampus.test'],['name'=>'Peminjam Demo','password'=>Hash::make('password'),'role'=>'peminjam']);
$c=Category::firstOrCreate(['name'=>'Elektronik']);$l=Location::firstOrCreate(['name'=>'Lab Komputer']);
Item::firstOrCreate(['code'=>'INV-001'],['name'=>'Komputer Desktop','category_id'=>$c->id,'location_id'=>$l->id,'quantity'=>10,'available_quantity'=>10,'condition'=>'baik','description'=>'Komputer untuk praktikum']);
} }
