<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Dress;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'active_rentals' => Rental::whereIn('status', [RentalStatus::OnGoing, RentalStatus::Pending])->count(),
            'total_revenue' => Rental::where('status', RentalStatus::Returned)->sum('total_price'),
            'total_customers' => Customer::count(),
            'overdue_rentals' => Rental::where('status', RentalStatus::OnGoing)
                                    ->whereNotNull('return_date')
                                    ->whereDate('return_date', '<', today())
                                    ->count(),
            'total_dresses' => Dress::count(),
            'low_stock_dresses' => Dress::where('stock', '<=', 2)->count()
        ];
    

        // Recent rentals (last 5)
        $recentRentals = Rental::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // Top rented dresses (by how many rental_details reference them)
        $topDresses = Dress::withCount('rentalDetails')
            ->orderByDesc('rental_details_count')
            ->take(5)
            ->get();

        // Rental trend: count per status
        $statusBreakdown = Rental::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact(
            'stats',
            'recentRentals',
            'topDresses',
            'statusBreakdown',
        ));
    }
}