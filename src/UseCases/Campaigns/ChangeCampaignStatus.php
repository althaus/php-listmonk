<?php

namespace Althaus\Listmonk\UseCases\Campaigns;

use Althaus\Listmonk\Builders\CampaignBuilder;
use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Models\CampaignModel;

class ChangeCampaignStatus
{
    private ListmonkApi $api;
    private CampaignBuilder $campaignBuilder;

    public function __construct(ListmonkApi $api, CampaignBuilder $campaignBuilder)
    {
        $this->api = $api;
        $this->campaignBuilder = $campaignBuilder;
    }

    public function __invoke(int $id, string $newStatus): CampaignModel
    {
        $availableStatus = ['scheduled', 'running', 'paused', 'cancelled'];
        if (!in_array($newStatus, $availableStatus)) {
            throw new \LogicException('Invalid campaign status');
        }

        $data = [
            'status' => $newStatus
        ];

        $response = $this->api->put('/campaigns/' . $id . '/status', $data);
        return $this->campaignBuilder->__invoke($response);
    }
}
