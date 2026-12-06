<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutation extends Model
{
    protected $fillable = [
        'item_id',
        'source_location_id',
        'destination_location_id',
        'destination_item_id',
        'jumlah',
        'tanggal_mutasi',
        'keterangan',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sourceLocation()
    {
        return $this->belongsTo(Location::class, 'source_location_id');
    }

    public function destinationLocation()
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function destinationItem()
    {
        return $this->belongsTo(Item::class, 'destination_item_id');
    }
}
