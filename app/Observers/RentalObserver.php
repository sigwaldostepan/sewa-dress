<?php

namespace App\Observers;

use App\Enums\RentalStatus;
use App\Models\Rental;

class RentalObserver
{
    public function updated(Rental $rental)
    {
        if ($rental->isDirty('status')) {
            $oldStatus = $rental->getOriginal('status');
            $newStatus = $rental->status;

            $wasActive = in_array($oldStatus->value ?? $oldStatus, [RentalStatus::Pending->value, RentalStatus::OnGoing->value]);
            $isActive = in_array($newStatus->value ?? $newStatus, [RentalStatus::Pending->value, RentalStatus::OnGoing->value]);

            // increment the dress stock
            // if the old status is between ['pending', 'ongoing']
            // and the new status is between ['canceled', 'returned']
            if ($wasActive && !$isActive) {
                $rental->load('details.dress');

                foreach ($rental->details as $detail) {
                    $detail->dress?->increment('stock');
                }
            } 
            // decrement the dress stock
            // if the old status is between ['cancelled', 'returned']
            // and the new status is between ['pending', 'ongoing']
            else if (!$wasActive && $isActive) {
                $rental->load('details.dress');
                
                foreach($rental->details as $detail) {
                    $detail->dress?->decrement('stock');
                }
            }
        }
    }

    public function deleting(Rental $rental)
    {
        $status = $rental->status->value ?? $rental->status;

        // return the stock back
        // if the current rental status between ['pending', 'ongoing']
        if (in_array($status, [RentalStatus::Pending->value, RentalStatus::OnGoing->value])) {
            $rental->load('details.dress');
            foreach ($rental->details as $detail) {
                $detail->dress->increment('stock');
            }
        }
    }
}