<?php

namespace Althaus\Listmonk\UseCases\Campaigns;

use Althaus\Listmonk\Builders\CampaignBuilder;
use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Models\PaginatorModel;

class GetAllCampaigns
{
    private ListmonkApi $api;
    private CampaignBuilder $campaignBuilder;

    public function __construct(ListmonkApi $api, CampaignBuilder $campaignBuilder)
    {
        $this->api = $api;
        $this->campaignBuilder = $campaignBuilder;
    }

    public function __invoke(int $page = 1, int $perPage = 100): PaginatorModel
    {
        $data = $this->api->get('/campaigns?page='.$page.'&per_page='.$perPage);
        $campaigns = array_map(fn(array $data) => $this->campaignBuilder->__invoke($data), $data['results']);

        return new PaginatorModel(
            $campaigns,
            $data['total'],
            $data['per_page'],
            $data['page']
        );
    }
}
