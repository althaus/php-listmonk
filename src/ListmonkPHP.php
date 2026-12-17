<?php

namespace Althaus\Listmonk;

use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\API\ListmonkCampaignsApi;
use Althaus\Listmonk\API\ListmonkListsApi;
use Althaus\Listmonk\API\ListmonkSubscriberApi;
use Althaus\Listmonk\API\ListmonkTransactionalMessageApi;
use Psr\Http\Client\ClientInterface;

class ListmonkPHP
{
    private ListmonkApi $api;
    private ListmonkSubscriberApi $subscriberApi;
    private ListmonkListsApi $listsApi;
    private ListmonkCampaignsApi $campaignsApi;

    private ListmonkTransactionalMessageApi $transactionalMessageApi;

    public function __construct(string $url, array $credentials = [], ?ClientInterface $client = null)
    {
        $username = $credentials['username'] ?? null;
        $password = $credentials['password'] ?? null;

        $this->api = new ListmonkApi($url, $username, $password, $client);
        $this->subscriberApi = new ListmonkSubscriberApi($this->api);
        $this->listsApi = new ListmonkListsApi($this->api);
        $this->campaignsApi = new ListmonkCampaignsApi($this->api);
        $this->transactionalMessageApi = new ListmonkTransactionalMessageApi($this->api);
    }

    public function getSubscribersApi(): ListmonkSubscriberApi
    {
        return $this->subscriberApi;
    }

    public function getListsApi(): ListmonkListsApi
    {
        return $this->listsApi;
    }

    public function getCampaignsApi(): ListmonkCampaignsApi
    {
        return $this->campaignsApi;
    }

    public function getTransactionalMessageApi(): ListmonkTransactionalMessageApi
    {
        return $this->transactionalMessageApi;
    }
}
