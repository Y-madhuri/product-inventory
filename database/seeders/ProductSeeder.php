<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * ProductSeeder — populates storage/app/products.json with demo data.
 *
 * Run with:
 *   php artisan db:seed --class=ProductSeeder
 *   php artisan db:seed   (calls DatabaseSeeder which calls this)
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $demo = [
            ['product_name' => 'Wireless Mechanical Keyboard', 'quantity' => 35,  'price' => 89.99],
            ['product_name' => 'USB-C Hub 7-in-1',             'quantity' => 120, 'price' => 34.50],
            ['product_name' => '27" 4K Monitor',               'quantity' => 18,  'price' => 399.00],
            ['product_name' => 'Ergonomic Office Chair',       'quantity' => 9,   'price' => 249.95],
            ['product_name' => 'Noise-Cancelling Headphones',  'quantity' => 55,  'price' => 149.99],
        ];

        $records = [];
        $base    = Carbon::now()->subDays(count($demo));

        foreach ($demo as $i => $item) {
            $records[] = [
                'id'           => (string) Str::uuid(),
                'product_name' => $item['product_name'],
                'quantity'     => $item['quantity'],
                'price'        => $item['price'],
                'created_at'   => $base->copy()->addDays($i)->toDateTimeString(),
            ];
        }

        Storage::put('products.json', json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->command->info('✅  products.json seeded with ' . count($records) . ' demo records.');
    }
}
