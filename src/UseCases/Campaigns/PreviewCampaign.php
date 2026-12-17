<?php

namespace Althaus\Listmonk\UseCases\Campaigns;

use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Exceptions\ApiClientException;

class PreviewCampaign
{
    private ListmonkApi $api;

    public function __construct(ListmonkApi $api)
    {
        $this->api = $api;
    }

    public function __invoke(int $campaignId): ?string
    {
        try {
            $previewContent = $this->api->post('/campaigns/'.$campaignId.'/preview', []);
            return $previewContent['preview'] ?? null;
        } catch (ApiClientException $e) {
            return null;
        }
    }
}
