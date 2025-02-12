<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPCustomerResource;
use App\Models\ERP\ERPCustomer;

class ERPCustomerController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return ERPCustomerResource::collection(
            ERPCustomer::with('organization')->orderBy('NAME')->get()
        );
    }
}
