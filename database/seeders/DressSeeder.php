<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DressSeeder extends Seeder
{
    public function run(): void
    {
        // Copy bundled sample images to the public storage disk
        $this->copyImages();

        $dresses = [
            [
                'name'        => 'Gaun Pengantin Putih Elegan',
                'description' => 'Gaun pengantin putih dengan detail bordir halus dan ekor panjang. Cocok untuk pernikahan formal dan sakral.',
                'code'        => 'GPN-001',
                'image'       => 'dresses/dress-1.jpg',
                'stock'       => 3,
                'price'       => 500000,
                'size'        => 'M',
                'categories'  => ['Gaun Pengantin'],
            ],
            [
                'name'        => 'Gaun Pesta Malam Ungu',
                'description' => 'Gaun pesta mewah berwarna ungu tua dengan aksen sequin dan potongan modern. Ideal untuk acara gala dinner.',
                'code'        => 'GPM-001',
                'image'       => 'dresses/dress-2.jpg',
                'stock'       => 5,
                'price'       => 250000,
                'size'        => 'S',
                'categories'  => ['Gaun Pesta'],
            ],
            [
                'name'        => 'Jas Pria Classic Navy',
                'description' => 'Jas pria formal berwarna navy dengan jahitan rapi dan bahan premium. Sempurna untuk acara resmi maupun pernikahan.',
                'code'        => 'JPC-001',
                'image'       => 'dresses/men-suit-1.webp',
                'stock'       => 4,
                'price'       => 300000,
                'size'        => 'L',
                'categories'  => ['Jas Pria'],
            ],
            [
                'name'        => 'Kebaya Merah Tradisional',
                'description' => 'Kebaya merah bermotif batik khas Jawa dengan paduan kain jarik yang anggun. Cocok untuk acara adat dan pernikahan tradisional.',
                'code'        => 'KBY-001',
                'image'       => 'dresses/dress-1.jpg',
                'stock'       => 6,
                'price'       => 180000,
                'size'        => 'M',
                'categories'  => ['Kebaya', 'Batik'],
            ],
            [
                'name'        => 'Gaun Pengantin Gold Luxury',
                'description' => 'Gaun pengantin premium berwarna champagne gold dengan detail renda halus Prancis. Mewah dan berkesan.',
                'code'        => 'GPN-002',
                'image'       => 'dresses/dress-2.jpg',
                'stock'       => 2,
                'price'       => 750000,
                'size'        => 'L',
                'categories'  => ['Gaun Pengantin'],
            ],
        ];

        foreach ($dresses as $data) {
            $categoryNames = $data['categories'];
            unset($data['categories']);

            $dress = Dress::create($data);

            $categoryIds = Category::whereIn('name', $categoryNames)->pluck('id');
            $dress->categories()->attach($categoryIds);
        }
    }

    /**
     * Copy bundled seeder images to the public storage disk.
     */
    private function copyImages(): void
    {
        $sourceDir = database_path('seeders/images');
        $files = [
            'dress-1.jpg',
            'dress-2.jpg',
            'men-suit-1.webp',
        ];

        foreach ($files as $filename) {
            $sourcePath = $sourceDir . DIRECTORY_SEPARATOR . $filename;
            $destPath = 'dresses/' . $filename;

            if (file_exists($sourcePath) && ! Storage::disk('public')->exists($destPath)) {
                Storage::disk('public')->put($destPath, file_get_contents($sourcePath));
            }
        }
    }
}
