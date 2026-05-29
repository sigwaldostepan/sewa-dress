<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalDetail extends Model
{
    protected $fillable = [
        'dress_id',
        'rental_id',
        'price',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function dress() 
    {
        return $this->belongsTo(Dress::class);
    }
}