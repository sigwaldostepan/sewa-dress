<?php

namespace App\Enums;

enum RentalStatus: string
{
    case Pending = 'pending';
    case OnGoing = 'ongoing';
    case Returned = 'returned';
    case Cancelled = 'cancelled';
}