<?php

namespace App\Http\Controllers;

use App\Actions\CreateProduct;
use App\Actions\UpdateProduct;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductCategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $results = QueryBuilder::for(Product::class)
            ->defaultSort('-created_at')
            ->with(['media', 'productCategories', 'file'])
            ->allowedFilters([
                AllowedFilter::exact('productCategories.slug'),
            ])->paginate($request->limit ?? 6);

        return inertia('Products/Index', [
            'products' => ProductResource::collection($results),
            'productCategories' => ProductCategoryResource::collection(ProductCategory::all()),
            'activeOrder' => auth()->user()->activeOrder ? OrderResource::make(auth()->user()->activeOrder->load('orderItems.product')) : null,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', Product::class);

        CreateProduct::run($request);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return inertia('Products/Show', [
            'product' => ProductResource::make($product->load([
                'media',
                'productCategories',
                'file',
            ])),
            'productCategories' => ProductCategoryResource::collection(ProductCategory::all()),
            'activeOrder' => auth()->user()->activeOrder ? OrderResource::make(auth()->user()->activeOrder->load('orderItems.product')) : null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $product = UpdateProduct::run($request, $product);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return to_route('products.index');
    }
}
