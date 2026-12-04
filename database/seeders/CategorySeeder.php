<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Kategori induk
        $categories = [
            'fashion' => 'Fashion',
            'elektronik' => 'Elektronik',
            'buku-alat-tulis' => 'Buku dan Alat Tulis',
            'perlengkapan-kos' => 'Perlengkapan Kos',
        ];

        $parents = [];

        foreach ($categories as $slug => $name) {
            $parents[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'parent_id' => null,
                    'name' => $name,
                ]
            );
        }

        // Kategori anak
        $children = [
            'fashion' => [
                'pakaian' => 'Pakaian',
                'tas' => 'Tas',
                'sepatu' => 'Sepatu',
            ],

            'elektronik' => [
                'handphone' => 'Handphone',
                'laptop-komputer' => 'Laptop dan Komputer',
                'aksesoris-elektronik' => 'Aksesoris Elektronik',
            ],

            'buku-alat-tulis' => [
                'buku-kuliah' => 'Buku Kuliah',
                'alat-tulis' => 'Alat Tulis',
                'modul-catatan' => 'Modul dan Catatan',
            ],

            'perlengkapan-kos' => [
                'perabot-kos' => 'Perabot Kos',
                'peralatan-dapur' => 'Peralatan Dapur',
                'perlengkapan-tidur' => 'Perlengkapan Tidur',
            ],
        ];

        foreach ($children as $parentSlug => $items) {
            foreach ($items as $slug => $name) {
                Category::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'parent_id' => $parents[$parentSlug]->id,
                        'name' => $name,
                    ]
                );
            }
        }
    }
}
