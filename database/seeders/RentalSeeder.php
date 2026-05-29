<?php

namespace Database\Seeders;

use App\Enums\RentalStatus;
use App\Models\Customer;
use App\Models\Dress;
use App\Models\Rental;
use App\Models\RentalDetail;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $dresses = Dress::all();

        $rentals = [
            // Rental 1 - Ongoing, 2 dresses
            [
                'customer'    => $customers->where('name', 'Siti Rahayu')->first(),
                'rental_date' => now()->subDays(3)->toDateString(),
                'return_date' => now()->addDays(4)->toDateString(),
                'status'      => RentalStatus::OnGoing,
                'notes'       => 'Tolong pastikan gaun sudah dicuci bersih sebelum dikirim.',
                'items'       => [
                    $dresses->where('code', 'GPN-001')->first(),
                    $dresses->where('code', 'KBY-001')->first(),
                ],
            ],
            // Rental 2 - Returned
            [
                'customer'    => $customers->where('name', 'Dewi Lestari')->first(),
                'rental_date' => now()->subDays(10)->toDateString(),
                'return_date' => now()->subDays(3)->toDateString(),
                'status'      => RentalStatus::Returned,
                'notes'       => null,
                'items'       => [
                    $dresses->where('code', 'GPM-001')->first(),
                ],
            ],
            // Rental 3 - Pending, 3 dresses
            [
                'customer'    => $customers->where('name', 'Rina Wulandari')->first(),
                'rental_date' => now()->addDay()->toDateString(),
                'return_date' => now()->addDays(5)->toDateString(),
                'status'      => RentalStatus::Pending,
                'notes'       => 'Butuh 1 set lengkap untuk resepsi pernikahan.',
                'items'       => [
                    $dresses->where('code', 'GPN-002')->first(),
                    $dresses->where('code', 'JPC-001')->first(),
                ],
            ],
            // Rental 4 - Cancelled
            [
                'customer'    => $customers->where('name', 'Ahmad Fauzi')->first(),
                'rental_date' => now()->subDays(5)->toDateString(),
                'return_date' => now()->subDays(2)->toDateString(),
                'status'      => RentalStatus::Cancelled,
                'notes'       => 'Dibatalkan karena acara ditunda.',
                'items'       => [
                    $dresses->where('code', 'JPC-001')->first(),
                ],
            ],
        ];

        foreach ($rentals as $data) {
            $customer = $data['customer'];
            $items = array_filter($data['items']); // remove nulls

            if (! $customer || empty($items)) {
                continue;
            }

            $totalPrice = collect($items)->sum('price');

            // Create header — use DB insert to bypass stock observer during seeding
            $rental = Rental::create([
                'customer_id' => $customer->id,
                'rental_date' => $data['rental_date'],
                'return_date' => $data['return_date'],
                'status'      => $data['status'],
                'notes'       => $data['notes'],
                'total_price' => $totalPrice,
            ]);

            // Create detail items directly, bypassing the booted() observer
            foreach ($items as $dress) {
                RentalDetail::withoutEvents(function () use ($rental, $dress) {
                    RentalDetail::create([
                        'rental_id' => $rental->id,
                        'dress_id'  => $dress->id,
                        'price'     => $dress->price,
                    ]);
                });
            }

            // Manually adjust dress stock based on final seeded status
            $isActive = in_array($data['status'], [RentalStatus::Pending, RentalStatus::OnGoing]);
            if ($isActive) {
                foreach ($items as $dress) {
                    $dress->decrement('stock');
                }
            }
        }
    }
}
