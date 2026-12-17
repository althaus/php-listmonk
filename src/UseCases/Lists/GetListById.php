<?php

namespace Althaus\Listmonk\UseCases\Lists;

use Althaus\Listmonk\Builders\ListBuilder;
use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Exceptions\ApiClientException;
use Althaus\Listmonk\Models\ListModel;

class GetListById
{
    private ListmonkApi $api;
    private ListBuilder $listBuilder;

    public function __construct(ListmonkApi $api, ListBuilder $listBuilder)
    {
        $this->api = $api;
        $this->listBuilder = $listBuilder;
    }

    public function __invoke(int $id): ?ListModel
    {
        try {
            $listData = $this->api->get('/lists/' . $id);
            return $this->listBuilder->__invoke($listData);
        } catch (ApiClientException $e) {
            return null;
        }
    }
}
