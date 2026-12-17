<?php

namespace Althaus\Listmonk\API;

use Althaus\Listmonk\Builders\ListBuilder;
use Althaus\Listmonk\Models\ListModel;
use Althaus\Listmonk\Models\PaginatorModel;
use Althaus\Listmonk\UseCases\Lists\GetAllLists;
use Althaus\Listmonk\UseCases\Lists\GetListById;

class ListmonkListsApi
{
    private ListmonkApi $api;
    private ListBuilder $listBuilder;

    public function __construct(ListmonkApi $api, ListBuilder $listBuilder = null)
    {
        $this->api = $api;
        $this->listBuilder = $listBuilder ?? new ListBuilder();
    }

    public function getAllLists(int $page = 1, int $perPage = 100): PaginatorModel
    {
        $useCase = new GetAllLists($this->api, $this->listBuilder);
        return $useCase->__invoke($page, $perPage);
    }

    public function getListById(int $id): ?ListModel
    {
        $useCase = new GetListById($this->api, $this->listBuilder);
        return $useCase->__invoke($id);
    }
}
