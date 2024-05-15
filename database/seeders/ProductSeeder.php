<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment(['local'])) {
            $products = Product::factory()->count(10)->create();

            $products->each(function (Product $product) {
                $product->productCategories()->attach(ProductCategory::inRandomOrder()->first());
            });
        }
    }
}
