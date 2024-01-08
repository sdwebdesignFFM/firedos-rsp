<?php

namespace App\Actions;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\TemporaryMedia;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CreateProduct
{
    use AsAction;

    public function handle(StoreProductRequest $request): Product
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

            if (
                $request->filled('temporary_featured_image') &&
                count($request->temporary_featured_image) > 0
            ) {
                $media = Media::query()->where('id', $request->temporary_featured_image)->get();

                $media->each->move($product, 'featured');
            }

            if (
                $request->filled('temporary_gallery_images') &&
                count($request->temporary_gallery_images) > 0
            ) {
                $media = Media::query()
                    ->whereIn('id', $request->collect('temporary_gallery_images')->pluck('id'))
                    ->get();

                $media->each->move($product, 'gallery');
            }

            if ($request->filled('categoryIds')) {
                $product->productCategories()->attach($request->safe()->categoryIds);
            }

            return $product;
        });
    }
}
