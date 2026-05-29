<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'    => 'Siti Rahayu',
                'phone'   => '081234567890',
                'address' => 'Jl. Melati No. 12, Yogyakarta',
            ],
            [
                'name'    => 'Budi Santoso',
                'phone'   => '082345678901',
                'address' => 'Jl. Mawar No. 5, Semarang',
            ],
            [
                'name'    => 'Dewi Lestari',
                'phone'   => '083456789012',
                'address' => 'Jl. Anggrek No. 8, Solo',
            ],
            [
                'name'    => 'Ahmad Fauzi',
                'phone'   => '085678901234',
                'address' => 'Jl. Kenanga No. 3, Surabaya',
            ],
            [
                'name'    => 'Rina Wulandari',
                'phone'   => '087890123456',
                'address' => 'Jl. Dahlia No. 21, Jakarta',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
