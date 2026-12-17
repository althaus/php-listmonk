<?php

namespace Althaus\Listmonk\API;

use Althaus\Listmonk\Models\TransactionalMessageModel;
use Althaus\Listmonk\UseCases\Transactional\SendTransactionalMessage;

class ListmonkTransactionalMessageApi
{
    private ListmonkApi $api;

    public function __construct(ListmonkApi $api)
    {
        $this->api = $api;
    }

    public function sendTransactionalMessage(TransactionalMessageModel $transactionalMessage): bool
    {
        $useCase = new SendTransactionalMessage($this->api);

        return $useCase->__invoke($transactionalMessage);
    }
}
