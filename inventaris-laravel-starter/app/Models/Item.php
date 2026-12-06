<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Item extends Model { protected $fillable=['code','name','category_id','location_id','quantity','available_quantity','condition','description']; public function category(){return $this->belongsTo(Category::class);} public function location(){return $this->belongsTo(Location::class);} public function loanDetails(){return $this->hasMany(LoanDetail::class);} }
