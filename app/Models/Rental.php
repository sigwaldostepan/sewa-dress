<?php

namespace App\Models;

use App\Enums\RentalStatus;
use App\Observers\RentalObserver;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([RentalObserver::class])]
class Rental extends Model
{
    use CrudTrait;
  protected $fillable = [
    'customer_id',
    'rental_date',
    'return_date',
    'status',
    'total_price',
    'notes',
  ];

  protected $casts = [
    'status' => RentalStatus::class
  ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }

  public function details() 
  {
    return $this->hasMany(RentalDetail::class);
  }
}