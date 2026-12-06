<?php
namespace App\Http\Controllers;
use App\Models\{Item,Loan,Category,Location};
class DashboardController extends Controller { public function index(){return view('dashboard.index',['items'=>Item::count(),'categories'=>Category::count(),'locations'=>Location::count(),'pending'=>Loan::where('status','pending')->count(),'recent'=>Loan::with('user')->latest()->take(5)->get()]);} }
