<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert 1 manual product
        DB::table('products')->insert([
            'image'       => 'https://placehold.co/150x150/212529/ffffff?text=Manual',
            'name'        => 'Produk Manual Pertama',
            'description' => 'Ini adalah produk yang dimasukkan secara manual melalui seeder.',
            'price'       => 150000,
            'stock'       => 20,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // Generate 10 dummy products using Faker via Factory
        Product::factory(10)->create();
    }
}
