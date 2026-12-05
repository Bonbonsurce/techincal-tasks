<?php

namespace Test\Equipment\Integration\Crm;

use Bitrix\Crm\Service\Container;
use Bitrix\Crm\Service\ParentFieldManager;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Bitrix\Main\Loader;
use Test\Equipment\Config;
use Test\Equipment\EquipmentList;

final class Tab
{
    public static function onEntityDetailsTabsInitialized(Event $event): EventResult
    {
        if (!Loader::includeModule('crm')) {
            return new EventResult(EventResult::UNDEFINED);
        }

        $entityTypeId = (int)$event->getParameter('entityTypeID');
        $entityId = (int)$event->getParameter('entityID');
        $smartProcessTypeId = Config::getSmartProcessEntityTypeId();
        if ($smartProcessTypeId <= 0 || $entityTypeId !== $smartProcessTypeId) {
            return new EventResult(EventResult::UNDEFINED);
        }

        $tabs = $event->getParameter('tabs');
        if (!is_array($tabs)) {
            $tabs = [];
        }

        $dealId = self::dealId($entityTypeId, $entityId);
        $tabs[] = [
            'id' => 'test_equipment',
            'name' => Config::HL_TITLE,
            'enabled' => $entityId > 0,
            'loader' => [
                'serviceUrl' => EquipmentList::lazyLoadUrl($dealId),
                'componentData' => [
                    'template' => '',
                    'params' => [
                        'DEAL_ID' => $dealId,
                    ],
                ],
            ],
        ];

        return new EventResult(EventResult::SUCCESS, [
            'tabs' => $tabs,
        ]);
    }

    private static function dealId(int $entityTypeId, int $entityId): int
    {
        if ($entityId <= 0) {
            return 0;
        }

        $factory = Container::getInstance()->getFactory($entityTypeId);
        $item = $factory ? $factory->getItem($entityId) : null;
        if ($item === null) {
            return 0;
        }

        return (int)$item->get(ParentFieldManager::getParentFieldName(\CCrmOwnerType::Deal));
    }
}
