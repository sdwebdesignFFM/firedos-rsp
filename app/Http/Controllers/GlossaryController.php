<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateGlossary;
use App\Http\Requests\GlossaryRequest;
use App\Http\Resources\GlossaryResource;
use App\Models\Glossary;
use App\Services\DeepLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GlossaryController extends Controller
{
    public function index(Request $request, DeepLService $service)
    {
        $this->authorize('viewAny', Glossary::class);

        $validated = $this->validate($request, [
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        return GlossaryResource::collection(
            Glossary::query()->paginate($validated['limit'] ?? 10)
        );
    }

    public function store(GlossaryRequest $request)
    {
        $this->authorize('create', Glossary::class);

        CreateOrUpdateGlossary::run($request);

        return back();
    }

    public function show(Glossary $glossary)
    {
        return GlossaryResource::make($glossary->load('entries'));
    }

    public function update(GlossaryRequest $request, Glossary $glossary)
    {
        CreateOrUpdateGlossary::run($request, $glossary);

        return back();
    }

    public function destroy(Glossary $glossary, DeepLService $service)
    {
        DB::transaction(function () use ($glossary, $service) {
            $service->deleteGlossary($glossary->glossary_id);
            $glossary->entries()->delete();
            $glossary->delete();
        });

        return response()->noContent();
    }
}
