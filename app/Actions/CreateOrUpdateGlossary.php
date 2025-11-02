<?php

namespace App\Actions;

use App\Http\Requests\GlossaryRequest;
use App\Models\Glossary;
use App\Models\GlossaryEntry;
use App\Services\DeepLService;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrUpdateGlossary
{
    use AsAction;

    public function __construct(public DeepLService $service)
    {
        //
    }

    public function handle(GlossaryRequest $request, ?Glossary $glossary = null): Glossary
    {
        return DB::transaction(function () use ($request, $glossary) {
            if ($glossary) {
                $this->deleteGlossary($glossary->glossary_id);
            }

            $name = $this->createName($request->source_lang, $request->target_lang);

            try {
                $glossaryInfo = $this->service->createGlossary(
                    name: $name,
                    sourceLang: $request->source_lang,
                    targetLang: $request->target_lang,
                    entries: array_column($request->collect('entries')->toArray(), 'target', 'source')
                );
            } catch (\DeepL\DeepLException $e) {
                if (str_contains($e->getMessage(), 'Too many glossaries')) {
                    $this->cleanupOrphanedGlossaries();

                    $glossaryInfo = $this->service->createGlossary(
                        name: $name,
                        sourceLang: $request->source_lang,
                        targetLang: $request->target_lang,
                        entries: array_column($request->collect('entries')->toArray(), 'target', 'source')
                    );
                } else {
                    throw $e;
                }
            }

            $newGlossary = Glossary::create([
                'glossary_id' => $glossaryInfo->glossaryId,
                'name' => $name,
                'source_lang' => $request->source_lang,
                'target_lang' => $request->target_lang,
            ]);

            GlossaryEntry::insert(
                $request->collect('entries')->map(function ($entry) use ($newGlossary) {
                    return [
                        'glossary_id' => $newGlossary->id,
                        'source' => $entry['source'],
                        'target' => $entry['target'],
                    ];
                })->toArray()
            );

            return $newGlossary;
        });
    }

    public function deleteGlossary(string $deepLGlossaryId)
    {
        $this->service->deleteGlossary($deepLGlossaryId);

        Glossary::query()
            ->where('glossary_id', $deepLGlossaryId)
            ->delete();
    }

    public function createName(string $sourceLang, string $targetLang): string
    {
        return $sourceLang.' to '.$targetLang;
    }

    protected function cleanupOrphanedGlossaries(): void
    {
        $deeplGlossaries = $this->service->getGlossaries();
        $dbGlossaryIds = Glossary::pluck('glossary_id')->toArray();

        foreach ($deeplGlossaries as $glossary) {
            if (! in_array($glossary->glossaryId, $dbGlossaryIds)) {
                $this->service->deleteGlossary($glossary->glossaryId);
            }
        }
    }
}
