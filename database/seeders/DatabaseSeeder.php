<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
        ]);

        $services = [
            [
                'name' => 'Haircut - Basic',
                'description' => 'Classic haircut with wash and blow-dry.',
                'price' => 250.00,
                'duration_minutes' => 30,
                'category' => 'Haircut',
                'is_active' => true,
            ],
            [
                'name' => 'Hair Color - Full',
                'description' => 'Full hair color with premium products.',
                'price' => 1500.00,
                'duration_minutes' => 120,
                'category' => 'Color',
                'is_active' => true,
            ],
            [
                'name' => 'Hair Treatment - Keratin',
                'description' => 'Keratin smoothing treatment.',
                'price' => 2500.00,
                'duration_minutes' => 180,
                'category' => 'Treatment',
                'is_active' => true,
            ],
            [
                'name' => 'Hair Spa',
                'description' => 'Relaxing hair spa with massage.',
                'price' => 800.00,
                'duration_minutes' => 60,
                'category' => 'Spa',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        $products = [
            [
                'name' => 'Shampoo - Professional',
                'description' => 'Professional grade shampoo for all hair types.',
                'price' => 450.00,
                'stock_quantity' => 50,
                'category' => 'Shampoo',
                'is_available' => true,
            ],
            [
                'name' => 'Conditioner - Repair',
                'description' => 'Deep repair conditioner.',
                'price' => 450.00,
                'stock_quantity' => 40,
                'category' => 'Conditioner',
                'is_available' => true,
            ],
            [
                'name' => 'Hair Serum - Argan Oil',
                'description' => 'Moroccan argan oil serum.',
                'price' => 350.00,
                'stock_quantity' => 30,
                'category' => 'Styling',
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
