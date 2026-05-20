<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductMetadata;

class CategoryMetadataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $metadataTec = Category::first()->metadata()->create([
            'id' => 'meta1',
            'name' => 'Metadata for Category 1',
        ]);
        $metadataCor = Category::skip(1)->first()->metadata()->create([
            'id' => 'cor teste',
            'name' => 'Metadata cor 2',
        ]);

        $metadataCor->values()->create([
            'id' => 'preto',
            'label' => 'Preto',
        ]);
        $metadataTec->values()->create([
            'id' => 'laravel',
            'label' => 'laravel',
        ]);
        $metadataTec->values()->create([
            'id' => 'php',
            'label' => 'PHP',
        ]);

        Product::first()->metadata()->create([
            'category_metadata_id' => 'cor',
            'metadata_value_id' => 'azul'
        ]);
        Product::first()->metadata()->create([
            'category_metadata_id' => 'tecnologia',
            'metadata_value_id' => 'laravel'
        ]);
    }
}
