<?php

namespace Althaus\Listmonk\UseCases\Subscribers;

use Althaus\Listmonk\Builders\SubscriberBuilder;
use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Exceptions\ApiClientException;
use Althaus\Listmonk\Models\SubscriberModel;

class GetSubscriberById
{
    private ListmonkApi $api;
    private SubscriberBuilder $subscriberBuilder;

    public function __construct(ListmonkApi $api, SubscriberBuilder $subscriberBuilder)
    {
        $this->api = $api;
        $this->subscriberBuilder = $subscriberBuilder;
    }

    public function __invoke(int $id): ?SubscriberModel
    {
        try {
            $subscriberData = $this->api->get('/subscribers/' . $id);
            return $this->subscriberBuilder->__invoke($subscriberData);
        } catch (ApiClientException $e) {
            return null;
        }
    }
}
