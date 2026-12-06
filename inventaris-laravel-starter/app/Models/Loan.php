<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Loan extends Model { protected $fillable=['user_id','loan_date','due_date','returned_at','status','notes','processed_by']; protected $casts=['loan_date'=>'date','due_date'=>'date','returned_at'=>'datetime']; public function user(){return $this->belongsTo(User::class);} public function processor(){return $this->belongsTo(User::class,'processed_by');} public function details(){return $this->hasMany(LoanDetail::class);} }
