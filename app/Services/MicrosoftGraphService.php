<?php

namespace App\Services;

use App\Models\OneDriveSync;
use Illuminate\Support\Collection;
use Microsoft\Graph\Generated\Drives\Item\SearchWithQ\SearchWithQRequestBuilderGetQueryParameters;
use Microsoft\Graph\Generated\Drives\Item\SearchWithQ\SearchWithQRequestBuilderGetRequestConfiguration;
use Microsoft\Graph\Generated\Models\DriveItem;
use Microsoft\Graph\Generated\Models\DriveItemCollectionResponse;
use Microsoft\Graph\GraphServiceClient;
use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Authentication\Oauth\ClientCredentialContext;
use Psr\Http\Message\StreamInterface;

class MicrosoftGraphService
{
    private ?ClientCredentialContext $tokenRequestContext = null;

    private ?GraphServiceClient $client = null;

    public function __construct()
    {
        $tenantId = config('services.azure.tenant_id');
        $clientId = config('services.azure.client_id');
        $clientSecret = config('services.azure.client_secret');

        if ($tenantId && $clientId && $clientSecret) {
            $this->tokenRequestContext = new ClientCredentialContext(
                $tenantId,
                $clientId,
                $clientSecret
            );
            $this->client = new GraphServiceClient($this->tokenRequestContext);
        }
    }

    /**
     * Check if the service is properly configured.
     */
    public function isConfigured(): bool
    {
        return $this->client !== null;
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
        $requestConfiguration = new SearchWithQRequestBuilderGetRequestConfiguration;
        $requestConfiguration->queryParameters = new SearchWithQRequestBuilderGetQueryParameters;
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

    /**
     * Get items from a SharePoint list.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getSharePointListItems(string $siteId, string $listId): Collection
    {
        try {
            $requestConfig = new \Microsoft\Graph\Generated\Sites\Item\Lists\Item\Items\ItemsRequestBuilderGetRequestConfiguration;
            $requestConfig->queryParameters = new \Microsoft\Graph\Generated\Sites\Item\Lists\Item\Items\ItemsRequestBuilderGetQueryParameters;
            $requestConfig->queryParameters->expand = ['fields'];

            $response = $this->client->sites()
                ->bySiteId($siteId)
                ->lists()
                ->byListId($listId)
                ->items()
                ->get($requestConfig)
                ->wait();

            $items = $response->getValue() ?? [];
            $result = [];

            foreach ($items as $item) {
                $fields = $item->getFields();

                if ($fields) {
                    $additionalData = $fields->getAdditionalData();
                    $result[] = [
                        'token' => $additionalData['Token'] ?? null,
                        'forms_id' => $additionalData['FormsId'] ?? null,
                        'timestamp' => $additionalData['Timestamp'] ?? $item->getCreatedDateTime()?->format('c'),
                    ];
                }
            }

            return collect($result);
        } catch (ApiException $e) {
            report($e);

            return collect();
        }
    }

    /**
     * Check if a survey response exists in the SharePoint list by completion token.
     */
    public function checkSurveyResponseExistsByToken(string $token): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $siteId = config('services.survey.sharepoint_site_id');
        $listId = config('services.survey.sharepoint_list_id');

        if (! $siteId || ! $listId || ! $token) {
            return false;
        }

        $items = $this->getSharePointListItems($siteId, $listId);
        $token = strtoupper(trim($token));

        return $items->contains(function ($item) use ($token) {
            $itemToken = strtoupper(trim($item['token'] ?? ''));

            return $itemToken === $token;
        });
    }
}
