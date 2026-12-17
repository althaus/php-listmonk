<?php

namespace Althaus\Listmonk\Builders;

use Althaus\Listmonk\Models\SubscriberAttributesModel;

class SubscriberAttributesBuilder
{
    public function __invoke(array $attribs): SubscriberAttributesModel
    {
        $attribsModel = new SubscriberAttributesModel();
        foreach ($attribs as $key => $value) {
            $attribsModel->set($key, $value);
        }

        return $attribsModel;
    }
}
