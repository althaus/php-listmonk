<?php

namespace Althaus\Listmonk\UseCases\Transactional;

use Althaus\Listmonk\API\ListmonkApi;
use Althaus\Listmonk\Models\TransactionalMessageModel;

class SendTransactionalMessage
{
    private ListmonkApi $api;
    public function __construct(ListmonkApi $api)
    {
        $this->api = $api;
    }

    public function __invoke(TransactionalMessageModel $messageModel): bool
    {
        $data = [
            'subscriber_email' => $messageModel->getSubscriberEmail(),
            'subscriber_id' => $messageModel->getSubscriberId(),
            'subscriber_emails' => $messageModel->getSubscriberEmails(),
            'subscriber_ids' => $messageModel->getSubscriberIds(),
            'template_id' => $messageModel->getTemplateId(),
            'from_email' => $messageModel->getFromEmail(),
            'data' => $messageModel->getData(),
            'headers' => $messageModel->getHeaders(),
            'messenger' => 'email', // not implemented yet
            'content_type' => $messageModel->getContentType(),
        ];

        $dataResponse = $this->api->post('/tx', $data);

        return true === $dataResponse;
    }
}
