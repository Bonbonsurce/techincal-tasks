<?php

namespace Test\Equipment;

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;

final class Config
{
    public const MODULE_ID = 'test.equipment';
    public const HL_NAME = 'TestEquipment';
    public const HL_TABLE = 'b_hlbd_test_equipment';
    public const HL_TITLE = 'Оборудование';
    public const SMART_PROCESS_CODE = 'test_equipment';
    public const SMART_PROCESS_TITLE = 'Заявка на оборудование';
    public const DEMO_DEAL_XML_ID = 'test_equipment_demo_deal';
    public const DEMO_ITEM_XML_ID = 'test_equipment_demo_item';
    public const DEMO_DEAL_TITLE = 'Тестовая сделка: оборудование';
    public const DEMO_ITEM_TITLE = 'Тестовая заявка на оборудование';
    public const HIGHLIGHT_USER_ID = 5;

    public static function getInt(OptionKey $key): int
    {
        return (int)Option::get(self::MODULE_ID, $key->value, 0);
    }

    public static function setInt(OptionKey $key, int $value): void
    {
        Option::set(self::MODULE_ID, $key->value, (string)$value);
    }

    public static function getSmartProcessEntityTypeId(): int
    {
        if (!Loader::includeModule('crm')) {
            return 0;
        }

        $stored = self::getInt(OptionKey::SmartProcessEntityTypeId);
        if ($stored > 0 && Container::getInstance()->getTypeByEntityTypeId($stored) !== null) {
            return $stored;
        }

        $found = self::findSmartProcessIds();
        if (count($found) !== 1) {
            return 0;
        }

        self::setInt(OptionKey::SmartProcessEntityTypeId, $found[0]);

        return $found[0];
    }

    /**
     * @return list<int>
     */
    public static function findSmartProcessIds(): array
    {
        $map = Container::getInstance()->getDynamicTypesMap();
        if (method_exists($map, 'load')) {
            $map->load();
        }

        $ids = [];
        foreach ($map->getTypesCollection() as $type) {
            $entityTypeId = (int)$type->getEntityTypeId();
            if ($type->getCode() !== self::SMART_PROCESS_CODE || !\CCrmOwnerType::isPossibleDynamicTypeId($entityTypeId)) {
                continue;
            }
            $ids[] = $entityTypeId;
        }

        return $ids;
    }
}
