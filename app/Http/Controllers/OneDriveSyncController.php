<?php

namespace App\Http\Controllers;

use App\Http\Requests\OneDriveSyncRequest;
use App\Http\Resources\OneDriveSyncResource;
use App\Models\Enums\OneDriveSyncStatus;
use App\Models\Folder;
use App\Models\OneDriveSync;
use App\Services\MicrosoftGraphService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Microsoft\Graph\Generated\Models\DriveItem;
use Spatie\QueryBuilder\QueryBuilder;

class OneDriveSyncController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        $results = QueryBuilder::for(OneDriveSync::class)
            ->with(['folder'])
            ->when($request->q, function ($query, $value) {
                $query->search($value);
            })
            ->defaultSort('folder_name')
            ->paginate($validated['limit'] ?? 10);

        return OneDriveSyncResource::collection($results);
    }

    public function store(OneDriveSyncRequest $request, MicrosoftGraphService $microsoftGraphService)
    {
        $parentReference = $microsoftGraphService->getDriveItem(
            driveId: config('services.azure.drive_id'),
            driveItemId: $request->safe()->driveItemId
        );

        // TODO: check if the driveItemId has files
        $driveItemWithChildren = $microsoftGraphService->getDriveItemChildren(
            driveId: config('services.azure.drive_id'),
            driveItemId: $request->safe()->driveItemId
        );

        /** @var array<DriveItem> $drive */
        $children = $driveItemWithChildren->getValue();
        $rootFolder = Folder::getSyncedOneDriveFolder();

        $oneDriveFolder = Folder::query()->create([
            'name' => $parentReference->getName(),
            'onedrive_id' => $parentReference->getId(),
            'parent_id' => $rootFolder->id,
            'owner_id' => $rootFolder->owner_id,
        ]);

        $oneDriveFolder->files()->createMany(collect($children)
            ->filter(fn (DriveItem $driveItem) => $driveItem->getFolder() === null)
            ->map(function (DriveItem $driveItem) use ($oneDriveFolder, $rootFolder) {
                return [
                    'onedrive_id' => $driveItem->getId(),
                    'folder_id' => $oneDriveFolder->id,
                    'owner_id' => $rootFolder->owner_id,
                    'name' => $driveItem->getName(),
                    // TODO: only 255 characters allowed
                    'path' => Str::limit($driveItem->getWebUrl(), 240),
                    'mime_type' => $driveItem->getFile()->getMimeType(),
                    'size' => $driveItem->getSize(),
                    'extension' => explode('.', $driveItem->getName())[1],
                ];
            }));

        $oneDriveSync = OneDriveSync::query()->create([
            'folder_id' => $oneDriveFolder->id,
            'folder_name' => $parentReference->getName(),
            'path' => $parentReference->getWebUrl(),
            'sync_status' => OneDriveSyncStatus::COMPLETED,
            'last_synced_at' => now(),
        ]);

        return OneDriveSyncResource::make($oneDriveSync);
    }

    public function destroy(OneDriveSync $oneDriveSync)
    {
        $oneDriveSync->folder->files()->delete();
        $oneDriveSync->folder->delete();
        $oneDriveSync->delete();

        return response()->noContent();
    }
}
