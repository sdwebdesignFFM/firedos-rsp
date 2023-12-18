<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrganization;
use App\Http\Requests\OrganizationRequest;
use App\Http\Resources\OrganizationResource;
use App\Models\Organization;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $query = QueryBuilder::for(Organization::class)
            ->defaultSort('name')
            ->when($request->q, function ($query, $value) {
                $query->search($value);
            });

        if ($request->filled('limit')) {
            $results = $query->paginate($request->limit);
        } else {
            $results = $query->get();
        }

        return OrganizationResource::collection($results);
    }

    public function store(OrganizationRequest $request)
    {
        $this->authorize('create', Organization::class);

        CreateOrganization::run($request->safe()->customerId);

        return back();
    }
}
