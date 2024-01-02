<?php

namespace App\Actions;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateProduct
{
    use AsAction;

    public function handle(ProductRequest $request): Product
    {
        return DB::transaction(function () use ($request) {
            $product = Product::create($request->only([
                'name',
                'description',
                'price',
                'quantity',
                'is_internal',
                'file_id',
            ]));

            if ($request->hasFile('featured_image')) {
                $product->addMediaFromRequest('featured_image')
                    ->toMediaCollection('featured');
            }

            if ($request->hasFile('gallery_images')) {
                $product->addMediaFromRequest('gallery_images')
                    ->toMediaCollection('gallery');
            }

            if ($request->filled('categoryIds')) {
                $product->productCategories()->attach($request->safe()->categoryIds);
            }

            return $product;
        });
    }
}
