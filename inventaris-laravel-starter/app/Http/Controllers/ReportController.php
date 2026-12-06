<?php
namespace App\Http\Controllers;
use App\Models\{Item,Loan}; use Illuminate\Http\Request;
class ReportController extends Controller { public function index(Request $r){$from=$r->input('from');$to=$r->input('to');$loans=Loan::with(['user','details.item'])->when($from,fn($q)=>$q->whereDate('loan_date','>=',$from))->when($to,fn($q)=>$q->whereDate('loan_date','<=',$to))->latest()->get();return view('reports.index',['items'=>Item::with(['category','location'])->get(),'loans'=>$loans,'from'=>$from,'to'=>$to]);} }
