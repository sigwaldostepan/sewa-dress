<?php

namespace App\Observers;

use App\Models\Dress;

class DressObserver
{    
    public function creating(Dress $dress): void
    {
        if (blank($dress->code)) {
            $lastDress = Dress::latest('created_at')->first();

            $number = 1;
            
            if ($lastDress && $lastDress->code) {
                $lastNumber = (int) preg_replace('/[^0-9]/', '', $lastDress->code);

                $number = $lastNumber + 1;
            }

            $dress->code = 'DRS-' . str_pad($number, 5, '0', STR_PAD_LEFT);
        }
    }

    public function created(Dress $dress): void
    {
        //
    }

    public function updated(Dress $dress): void
    {
        //
    }
    
    public function deleted(Dress $dress): void
    {
        //
    }

    public function restored(Dress $dress): void
    {
        //
    }

    public function forceDeleted(Dress $dress): void
    {
        
    }
}