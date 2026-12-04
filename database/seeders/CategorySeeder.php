<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Enam kategori utama PinTa.
            $categories = [
                'buku' => 'Buku',
                'elektronik' => 'Elektronik',
                'pakaian' => 'Pakaian',
                'sepatu' => 'Sepatu',
                'furnitur-kos' => 'Furnitur Kos',
                'lainnya' => 'Lainnya',
            ];

            $newCategories = [];

            foreach ($categories as $slug => $name) {
                $newCategories[$slug] = Category::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'parent_id' => null,
                        'name' => $name,
                    ]
                );
            }

            // Memindahkan produk dari kategori lama
            // ke kategori baru yang sesuai.
            $mapping = [
                'fashion' => 'pakaian',
                'tas' => 'lainnya',

                'handphone' => 'elektronik',
                'laptop-komputer' => 'elektronik',
                'aksesoris-elektronik' => 'elektronik',

                'buku-alat-tulis' => 'buku',
                'buku-kuliah' => 'buku',
                'alat-tulis' => 'buku',
                'modul-catatan' => 'buku',

                'perlengkapan-kos' => 'furnitur-kos',
                'perabot-kos' => 'furnitur-kos',
                'peralatan-dapur' => 'furnitur-kos',
                'perlengkapan-tidur' => 'furnitur-kos',
            ];

            foreach ($mapping as $oldSlug => $newSlug) {
                $oldCategory = Category::where('slug', $oldSlug)->first();

                if ($oldCategory) {
                    Listing::where('category_id', $oldCategory->id)
                        ->update([
                            'category_id' => $newCategories[$newSlug]->id,
                        ]);
                }
            }

            // Memindahkan produk dari kategori lama
            // yang memiliki slug sama dengan kategori baru.
            foreach ($newCategories as $slug => $newCategory) {
                $oldCategories = Category::where('slug', $slug)
                    ->where('id', '!=', $newCategory->id)
                    ->get();

                foreach ($oldCategories as $oldCategory) {
                    Listing::where('category_id', $oldCategory->id)
                        ->update([
                            'category_id' => $newCategory->id,
                        ]);
                }
            }

            // Hapus kategori lama agar tersisa enam kategori utama.
            $obsolete = Category::whereNotIn(
                'id',
                collect($newCategories)->pluck('id')
            );

            // Hapus kategori anak terlebih dahulu.
            (clone $obsolete)->whereNotNull('parent_id')->delete();

            // Kemudian hapus kategori induk lama.
            (clone $obsolete)->whereNull('parent_id')->delete();
        });

        $this->command->info('Enam kategori utama PinTa berhasil diperbarui.');
    }
}
