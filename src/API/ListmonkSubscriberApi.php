<?php

namespace Althaus\Listmonk\API;

use Althaus\Listmonk\Builders\ListBuilder;
use Althaus\Listmonk\Builders\SubscriberAttributesBuilder;
use Althaus\Listmonk\Builders\SubscriberBuilder;
use Althaus\Listmonk\Models\ListModel;
use Althaus\Listmonk\Models\PaginatorModel;
use Althaus\Listmonk\Models\SubscriberModel;
use Althaus\Listmonk\UseCases\Subscribers\CreateSubscriber;
use Althaus\Listmonk\UseCases\Subscribers\GetAllSubscribers;
use Althaus\Listmonk\UseCases\Subscribers\GetSubscriberByEmail;
use Althaus\Listmonk\UseCases\Subscribers\GetSubscriberById;
use Althaus\Listmonk\UseCases\Subscribers\UpdateSubscriberLists;

class ListmonkSubscriberApi
{
    private ListmonkApi $api;
    private SubscriberBuilder $builder;

    public function __construct(
        ListmonkApi $api,
        SubscriberBuilder $builder = null,
        SubscriberAttributesBuilder $attributesBuilder = null,
        ListBuilder $listSubscriptionBuilder = null
    )
    {
        $this->api = $api;
        $attributesBuilder = $attributesBuilder ?? new SubscriberAttributesBuilder();
        $listSubscriptionBuilder = $listSubscriptionBuilder ?? new ListBuilder();
        $this->builder = $builder ?? new SubscriberBuilder($attributesBuilder, $listSubscriptionBuilder);
    }

    public function createSubscriber(SubscriberModel $subscriber, bool $preconfirmedSubscriptions = false): SubscriberModel
    {
        $useCase = new CreateSubscriber($this->api, $this->builder);
        return $useCase->__invoke($subscriber, $preconfirmedSubscriptions);
    }

    public function getAllSubscriber(?int $page = 1, ?int $perPage = 100, ?string $query = null): PaginatorModel
    {
        $useCase = new GetAllSubscribers($this->api, $this->builder);
        return $useCase->__invoke($page, $perPage, $query);
    }

    /**
     * @throws \Exception
     */
    public function getSubscriberByEmail(string $email): SubscriberModel
    {
        $useCase = new GetSubscriberByEmail($this->api, $this->builder);
        return $useCase->__invoke($email);
    }

    public function getSubscriberById(int $id): SubscriberModel
    {
        $useCase = new GetSubscriberById($this->api, $this->builder);
        return $useCase->__invoke($id);
    }

    /**
     * @param array<int|SubscriberModel> $subscribers
     * @param array<int|ListModel> $lists
     */
    public function updateSubscriberLists(array $subscribers, string $action, array $lists, ?string $status = null): bool
    {
        $useCase = new UpdateSubscriberLists($this->api);
        return $useCase->__invoke($subscribers, $action, $lists, $status);
    }
}
