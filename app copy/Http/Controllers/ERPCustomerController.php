<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPCustomerResource;
use App\Models\ERP\ERPCustomer;
use App\Models\Organization;

class ERPCustomerController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        try {
            $erpCustomers = ERPCustomer::query()->orderBy('NAME1')->get();
            $organizations = Organization::all();
        } catch (\Throwable $th) {
            abort(404, 'Could not fetch customers from ERP system.');
        }

        $erpCustomers->transform(function ($erpCustomer) use ($organizations) {
            $organization = $organizations
                ->where('erp_id', $erpCustomer->CUSTOMER)
                ->first();

            if ($organization) {
                $erpCustomer->is_active = true;
            } else {
                $erpCustomer->is_active = false;
            }

            return $erpCustomer;
        });

        return ERPCustomerResource::collection($erpCustomers);
    }
}
