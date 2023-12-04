<?php

namespace App\Actions;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateProduct
{
    use AsAction;

    public function handle(ProductRequest $request, Product $product)
    {
        return DB::transaction(function () use ($request, $product) {
            $product->update($request->only([
                'name',
                'description',
                'price',
                'quantity',
            ]));

            $this->updateFeaturedImage($request, $product);
            $this->updateGalleryImages($request, $product);
            $this->updateCategory($request, $product);

            return $product;
        });
    }

    private function updateFeaturedImage(ProductRequest $request, Product $product)
    {
        if ($request->hasFile('featuredImage')) {
            $product->clearMediaCollection('featured');
            $product->addMediaFromRequest('featuredImage')
                ->toMediaCollection('featured');
        }
    }

    private function updateGalleryImages(ProductRequest $request, Product $product)
    {
        if ($request->hasFile('galleryImages')) {
            $product->clearMediaCollection('gallery');
            $product->addMediaFromRequest('galleryImages')
                ->toMediaCollection('gallery');
        }
    }

    private function updateCategory(ProductRequest $request, Product $product)
    {
        throw_unless($request->filled('category_id'), ValidationException::withMessages([
            'category_id' => 'The category field is required.',
        ]));

        $product->productCategories()->sync($request->category_id);
    }
}
