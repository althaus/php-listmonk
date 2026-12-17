<?php

namespace Althaus\Listmonk\UseCases\Campaigns;

use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Builders\CampaignBuilder;
use Althaus\Listmonk\Exceptions\ApiClientException;
use Althaus\Listmonk\Models\CampaignModel;

class GetCampaignById
{
    private ListmonkApi $api;
    private CampaignBuilder $campaignBuilder;

    public function __construct(ListmonkApi $api, CampaignBuilder $campaignBuilder)
    {
        $this->api = $api;
        $this->campaignBuilder = $campaignBuilder;
    }

    public function __invoke(int $id): ?CampaignModel
    {
        try {
            $campaignData = $this->api->get('/campaigns/' . $id);
            return $this->campaignBuilder->__invoke($campaignData);
        } catch (ApiClientException $e) {
            return null;
        }
    }
}
