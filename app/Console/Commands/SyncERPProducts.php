<?php

namespace App\Console\Commands;

use App\Models\ERPProduct;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class SyncERPProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-erp-products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync products from ERP';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Syncing products from ERP');

        $products = $this->getProducts();
        $erpProducts = $this->getERPProducts($products);

        if ($erpProducts->isEmpty()) {
            $this->warn('No products found in ERP');
            return;
        }

        $this->updateProducts($products, $erpProducts);

        $this->info("{$products->count()} products synced from ERP");
    }

    protected function getProducts(): Collection
    {
        return Product::all();
    }

    protected function getERPProducts(Collection $products): Collection
    {
        return ERPProduct::whereIn('MATERIAL', $products->pluck('erp_id'))
            ->get();
    }

    protected function updateProducts(Collection $products, Collection $erpProducts): void
    {
        $products->each(function ($product) use ($erpProducts) {
            $erpProduct = $erpProducts->where('MATERIAL', $product->erp_id)->first();

            if ($erpProduct) {
                $product->update([
                    'name' => $erpProduct->STEXT,
                    'description' => $erpProduct->LTEXT,
                    'price' => $erpProduct->PACKPRICE,
                    'condition' => $erpProduct->MATCOND,
                ]);
            }
        });
    }
}
