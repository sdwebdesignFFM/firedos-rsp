<?php

namespace App\Services;

use App\Models\OneDriveSync;
use Illuminate\Support\Collection;
use Microsoft\Graph\Generated\Drives\Item\SearchWithQ\SearchWithQRequestBuilderGetQueryParameters;
use Microsoft\Graph\Generated\Drives\Item\SearchWithQ\SearchWithQRequestBuilderGetRequestConfiguration;
use Microsoft\Graph\Generated\Models\DriveItem;
use Microsoft\Graph\Generated\Models\DriveItemCollectionResponse;
use Microsoft\Graph\Generated\Models\EntityType;
use Microsoft\Graph\Generated\Models\SearchQuery;
use Microsoft\Graph\Generated\Models\SearchRequest;
use Microsoft\Graph\Generated\Search\Query\QueryPostRequestBody;
use Microsoft\Graph\Generated\Search\Query\QueryPostResponse;
use Microsoft\Graph\GraphServiceClient;
use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Authentication\Oauth\ClientCredentialContext;
use Psr\Http\Message\StreamInterface;

class MicrosoftGraphService
{
    private ClientCredentialContext $tokenRequestContext;
    private GraphServiceClient $client;

    public function __construct()
    {
        $this->tokenRequestContext = new ClientCredentialContext(
            config('services.azure.tenant_id'),
            config('services.azure.client_id'),
            config('services.azure.client_secret')
        );
        $this->client = new GraphServiceClient($this->tokenRequestContext);
    }

    /**
     * Get a drive item by its ID.
     */
    public function getDriveItem(string $driveId, string $driveItemId): DriveItem
    {
        return $this->client->drives()
            ->byDriveId($driveId)
            ->items()
            ->byDriveItemId($driveItemId)
            ->get()
            ->wait();
    }

    /**
     * Get the children of a drive item.
     */
    public function getDriveItemChildren(string $driveId, string $driveItemId): DriveItemCollectionResponse
    {
        return $this->client->drives()
            ->byDriveId($driveId)
            ->items()
            ->byDriveItemId($driveItemId)
            ->children()
            ->get()
            ->wait();
    }

    public function getDriveItemContent(string $driveId, string $driveItemId): StreamInterface
    {
        return $this->client->drives()
            ->byDriveId($driveId)
            ->items()
            ->byDriveItemId($driveItemId)
            ->content()
            ->get()
            ->wait();
    }

    /**
     * Search for drive items.
     */
    public function searchDriveItems(string $query): Collection
    {
        $requestConfiguration = new SearchWithQRequestBuilderGetRequestConfiguration();
        $requestConfiguration->queryParameters = new SearchWithQRequestBuilderGetQueryParameters();
        $requestConfiguration->queryParameters->top = 30;

        try {
            /** @var array<DriveItem> $result */
            $result = $this->client->drives()
                ->byDriveId(config('services.azure.drive_id'))
                ->searchWithQ($query)
                ->get($requestConfiguration)
                ->wait()
                ->getValue();
        } catch (ApiException $e) {
            throw $e;
        }

        $syncs = OneDriveSync::with('folder')->get();

        $flattenedResult = [];
        foreach ($result as $item) {
            if ($item->getFolder() === null) {
                continue;
            }

            $flattenedResult[] = [
                'id' => $item->getId(),
                'name' => $item->getName(),
                'url' => $item->getWebUrl(),
                'hasSynced' => $syncs->contains('folder.onedrive_id', $item->getId()),
            ];
        }



        return collect($flattenedResult);
    }
}
