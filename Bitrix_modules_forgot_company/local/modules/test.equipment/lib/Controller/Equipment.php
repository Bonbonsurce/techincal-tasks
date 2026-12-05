<?php

namespace Test\Equipment\Controller;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Test\Equipment\DealAccess;
use Test\Equipment\EquipmentRepository;

class Equipment extends Controller
{
    protected function getDefaultPrefilters()
    {
        return [
            new ActionFilter\Authentication(),
            new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
            new ActionFilter\Csrf(),
        ];
    }

    public function countAction(int $dealId): ?array
    {
        if ($dealId <= 0) {
            return ['count' => 0, 'dealId' => 0];
        }
        if (!DealAccess::canRead($dealId)) {
            $this->addError(new Error('Нет доступа к сделке', 'ACCESS_DENIED'));

            return null;
        }
        if (EquipmentRepository::getDataClass() === null) {
            $this->addError(new Error('HL-блок «Оборудование» не найден', 'HL_NOT_FOUND'));

            return null;
        }

        return [
            'count' => EquipmentRepository::countByDeal($dealId),
            'dealId' => $dealId,
        ];
    }
}
