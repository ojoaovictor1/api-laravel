<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'label' => 'Produto de exemplo',
            'description' => 'Descrição do produto de exemplo',
            'price' => 99.99,
            'views-count' => 10,
            'sales-count' => 20,
            'category_id' => 1,
        ]);

        Product::create([
            'label' => 'Produto de exemplo 2',
            'description' => 'Descrição do produto de exemplo 2',
            'price' => 199.99,
            'views-count' => 0,
            'sales-count' => 0,
            'category_id' => 1,
        ]);
    }
}
