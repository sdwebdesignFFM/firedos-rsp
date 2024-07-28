<?php

namespace App\Http\Controllers;

use App\Models\ERPProduct;
use App\Models\Product;
use Illuminate\Http\Request;

class ERPProductController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $erpProducts = ERPProduct::query()->orderBy('MATERIAL')->get();
            $products = Product::all();
        } catch (\Throwable $th) {
            abort(404, 'Could not fetch products from ERP system.');
        }

        return $erpProducts->transform(function ($erpProduct) use ($products) {
            $product = $products
                ->where('erp_id', $erpProduct->MATERIAL)
                ->first();

            if ($product) {
                $erpProduct->is_active = true;
            } else {
                $erpProduct->is_active = false;
            }

            return $erpProduct;
        });
    }
}
