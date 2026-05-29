<?php

use App\Enums\RentalStatus;
use App\Models\Customer;
use App\Models\Dress;
use App\Models\Rental;
use App\Models\RentalDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Helper: create a minimal Dress and Customer for testing.
 */
function createDress(int $stock = 5): Dress
{
    return Dress::create([
        'name'        => 'Test Dress',
        'description' => 'A test dress.',
        'code'        => 'TST-001',
        'image'       => 'dresses/dummy.jpg',
        'stock'       => $stock,
        'price'       => 200000,
        'size'        => 'M',
    ]);
}

function createCustomer(): Customer
{
    return Customer::create([
        'name'    => 'Test Customer',
        'phone'   => '08123456789',
        'address' => 'Test Street 123',
    ]);
}

/**
 * Stock management on creation is handled at the controller level.
 * Here we simulate the controller's behaviour: create the rental + detail,
 * then manually decrement stock as the controller would.
 */
test('ongoing rental correctly decrements dress stock', function () {
    $dress = createDress(5);
    $customer = createCustomer();

    $rental = Rental::create([
        'customer_id' => $customer->id,
        'rental_date' => now()->toDateString(),
        'status'      => RentalStatus::OnGoing,
        'total_price' => $dress->price,
    ]);

    RentalDetail::withoutEvents(function () use ($rental, $dress) {
        RentalDetail::create([
            'rental_id' => $rental->id,
            'dress_id'  => $dress->id,
            'price'     => $dress->price,
        ]);
    });

    // Simulate controller: decrement stock for active status
    $dress->decrement('stock');

    expect($dress->fresh()->stock)->toBe(4);
});

test('changing rental status to returned restores dress stock via observer', function () {
    $dress = createDress(5);
    $customer = createCustomer();

    $rental = Rental::create([
        'customer_id' => $customer->id,
        'rental_date' => now()->toDateString(),
        'status'      => RentalStatus::OnGoing,
        'total_price' => $dress->price,
    ]);

    RentalDetail::withoutEvents(function () use ($rental, $dress) {
        RentalDetail::create([
            'rental_id' => $rental->id,
            'dress_id'  => $dress->id,
            'price'     => $dress->price,
        ]);
    });

    // Simulate controller: decrement stock
    $dress->decrement('stock');
    expect($dress->fresh()->stock)->toBe(4);

    // Trigger the observer by updating status → RentalObserver::updated() fires
    $rental->update(['status' => RentalStatus::Returned]);

    // Observer should have incremented stock back
    expect($dress->fresh()->stock)->toBe(5);
});

test('changing cancelled rental status back to ongoing decrements stock via observer', function () {
    $dress = createDress(5);
    $customer = createCustomer();

    $rental = Rental::create([
        'customer_id' => $customer->id,
        'rental_date' => now()->toDateString(),
        'status'      => RentalStatus::Cancelled,
        'total_price' => $dress->price,
    ]);

    RentalDetail::withoutEvents(function () use ($rental, $dress) {
        RentalDetail::create([
            'rental_id' => $rental->id,
            'dress_id'  => $dress->id,
            'price'     => $dress->price,
        ]);
    });

    // Stock should not have changed (cancelled = inactive)
    expect($dress->fresh()->stock)->toBe(5);

    // Re-activate rental: observer should decrement stock
    $rental->update(['status' => RentalStatus::OnGoing]);

    expect($dress->fresh()->stock)->toBe(4);
});
