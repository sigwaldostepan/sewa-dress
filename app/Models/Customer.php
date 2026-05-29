<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use CrudTrait;
    protected $fillable = [
        'name',
        'phone',
        'address'
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}