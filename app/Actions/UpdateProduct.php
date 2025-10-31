<?php

namespace App\Actions;

use App\Http\Requests\UpdateProductRequest;
use App\Models\Media;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateProduct
{
    use AsAction;

    public function handle(UpdateProductRequest $request, Product $product)
    {
        return DB::transaction(function () use ($request, $product) {
            $product->update($request->only([
                'name',
                'erp_id',
                'description',
                'price',
                'quantity',
                'is_digital',
                'file_id',
            ]));

            $this->removeImages($request, $product->getMedia('*'));
            $this->createFeaturedImage($request, $product);
            $this->createGalleryImages($request, $product);
            $this->updateCategories($request, $product);

            return $product;
        });
    }

    public function removeImages(UpdateProductRequest $request, Collection $media)
    {
        if (
            ! $request->filled('removed_image_ids') ||
            count($request->removed_image_ids) === 0
        ) {
            return;
        }

        $media->whereIn('id', $request->removed_image_ids)->each->delete();
    }

    private function createFeaturedImage(UpdateProductRequest $request, Product $product)
    {
        if (
            $request->filled('temporary_featured_image') &&
            count($request->temporary_featured_image) > 0
        ) {
            $media = Media::query()
                ->where('id', $request->temporary_featured_image['id'])
                ->get();

            $media->each->move($product, 'featured');
        }
    }

    private function createGalleryImages(UpdateProductRequest $request, Product $product)
    {
        if (
            $request->filled('temporary_gallery_images') &&
            count($request->temporary_gallery_images) > 0
        ) {
            $media = Media::query()
                ->whereIn('id', $request->collect('temporary_gallery_images')->pluck('id'))
                ->get();

            $media->each->move($product, 'gallery');
        }
    }

    private function updateCategories(UpdateProductRequest $request, Product $product)
    {
        throw_unless($request->filled('categoryIds'), ValidationException::withMessages([
            'categoryIds' => 'The product must have at least one category.',
        ]));

        $product->productCategories()->sync($request->categoryIds);
    }
}
