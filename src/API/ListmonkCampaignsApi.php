<?php

namespace Althaus\Listmonk\API;

use Althaus\Listmonk\Builders\CampaignBuilder;
use Althaus\Listmonk\Models\CampaignModel;
use Althaus\Listmonk\Models\PaginatorModel;
use Althaus\Listmonk\UseCases\Campaigns\ChangeCampaignStatus;
use Althaus\Listmonk\UseCases\Campaigns\CreateCampaign;
use Althaus\Listmonk\UseCases\Campaigns\GetAllCampaigns;
use Althaus\Listmonk\UseCases\Campaigns\GetCampaignById;
use Althaus\Listmonk\UseCases\Campaigns\PreviewCampaign;

class ListmonkCampaignsApi
{
    private ListmonkApi $api;
    private CampaignBuilder $campaignBuilder;

    public function __construct(ListmonkApi $api, CampaignBuilder $campaignBuilder = null)
    {
        $this->api = $api;
        $this->campaignBuilder = $campaignBuilder ?? new CampaignBuilder();
    }

    public function createCampaign(CampaignModel $campaign): CampaignModel
    {
        $useCase = new CreateCampaign($this->api, $this->campaignBuilder);
        return $useCase->__invoke($campaign);
    }

    public function getAllCampaigns(int $page = 1, int $perPage = 100): PaginatorModel
    {
        $useCase = new GetAllCampaigns($this->api, $this->campaignBuilder);
        return $useCase->__invoke($page, $perPage);
    }

    public function getCampaignById(int $id): CampaignModel
    {
        $useCase = new GetCampaignById($this->api, $this->campaignBuilder);
        return $useCase->__invoke($id);
    }

    public function changeCampaignStatus(int $id, string $newStatus): CampaignModel
    {
        $useCase = new ChangeCampaignStatus($this->api, $this->campaignBuilder);
        return $useCase->__invoke($id, $newStatus);
    }

    public function previewCampaign(int $campaignId): ?string
    {
        $useCase = new PreviewCampaign($this->api);
        return $useCase->__invoke($campaignId);
    }
}
