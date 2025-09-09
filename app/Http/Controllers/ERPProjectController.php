<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPProjectResource;
use App\Models\ERP\ERPProject;
use Illuminate\Http\Request;

class ERPProjectController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $this->authorize('viewAny', ERPProject::class);

        $query = ERPProject::active();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('TITEL', 'like', "%{$search}%")
                    ->orWhere('PRONUM', 'like', "%{$search}%")
                    ->orWhere('CLIENT', 'like', "%{$search}%")
                    ->orWhere('CONTACTNUM', 'like', "%{$search}%");
            });
        }

        if ($request->has('status')) {
            $query->where('STATUS', $request->input('status'));
        }

        if ($request->has('phase')) {
            $query->where('PHASE', $request->input('phase'));
        }

        $projects = $query->orderBy('CREATEDAT', 'desc')->get();

        return ERPProjectResource::collection($projects);
    }
}
