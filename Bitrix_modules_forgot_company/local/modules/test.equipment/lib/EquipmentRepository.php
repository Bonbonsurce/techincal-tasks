<?php

namespace Test\Equipment;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;

final class EquipmentRepository
{
    private static bool $resolved = false;

    private static ?string $dataClass = null;

    public static function hlBlockId(): int
    {
        $id = Config::getInt(OptionKey::HlBlockId);
        if ($id > 0) {
            return $id;
        }

        if (!Loader::includeModule('highloadblock')) {
            return 0;
        }

        $row = HighloadBlockTable::getList([
            'filter' => ['=NAME' => Config::HL_NAME],
            'select' => ['ID'],
            'limit' => 1,
        ])->fetch();

        return $row ? (int)$row['ID'] : 0;
    }

    public static function getDataClass(): ?string
    {
        if (self::$resolved) {
            return self::$dataClass;
        }

        self::$resolved = true;
        $hlBlockId = self::hlBlockId();
        if ($hlBlockId <= 0 || !Loader::includeModule('highloadblock')) {
            return null;
        }

        $row = HighloadBlockTable::getById($hlBlockId)->fetch();
        if (!$row) {
            return null;
        }

        self::$dataClass = HighloadBlockTable::compileEntity($row)->getDataClass();

        return self::$dataClass;
    }

    public static function countByDeal(int $dealId): int
    {
        $dataClass = self::getDataClass();
        if ($dealId <= 0 || $dataClass === null) {
            return 0;
        }

        return (int)$dataClass::getCount(['=' . EquipmentField::DealId->value => $dealId]);
    }

    /**
     * @return array<int, string>
     */
    public static function getTypeMap(): array
    {
        $hlBlockId = self::hlBlockId();

        return $hlBlockId > 0 ? EquipmentTypes::labelsById($hlBlockId) : [];
    }
}
