<?php

namespace App\Models;

use App\Enums\DressSize;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dress extends Model
{
    use CrudTrait;

    protected $table = 'dresses';
    protected $fillable = [
        'name',
        'description',
        'code',
        'image',
        'stock',
        'price',
        'size',
    ];

    public static function boot() 
    {
        parent::boot();
        static::deleting(function($obj) {
            if ($obj->image) {
                $path = str_replace('storage/', '', $obj->image);
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function categories() 
    {
        return $this->belongsToMany(Category::class, 'dress_categories');
    }

    public function rentalDetails()
    {
        return $this->hasMany(\App\Models\RentalDetail::class);
    }
}