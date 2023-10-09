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
            ]));

            if ($request->hasFile('featuredImage')) {
                $product->addMediaFromRequest('featuredImage')
                    ->toMediaCollection('featured');
            }

            if ($request->hasFile('galleryImages')) {
                $product->addMediaFromRequest('galleryImages')
                    ->toMediaCollection('gallery');
            }

            return $product;
        });
    }
}
