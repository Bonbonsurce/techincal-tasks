<?php

namespace Test\Equipment;

final class EquipmentTypes
{
    /** @var array<int, list<array<string, mixed>>> */
    private static array $cache = [];

    /**
     * @return array<int, string>
     */
    public static function labelsById(int $hlBlockId): array
    {
        $labels = [];
        foreach (self::rows($hlBlockId) as $row) {
            $labels[(int)$row['ID']] = (string)$row['VALUE'];
        }

        return $labels;
    }

    public static function idByXml(int $hlBlockId, EquipmentType $type): int
    {
        foreach (self::rows($hlBlockId) as $row) {
            if ((string)$row['XML_ID'] === $type->value) {
                return (int)$row['ID'];
            }
        }

        throw new \RuntimeException('В списке UF_TYPE нет значения «' . $type->label() . '»');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function rows(int $hlBlockId): array
    {
        if (isset(self::$cache[$hlBlockId])) {
            return self::$cache[$hlBlockId];
        }

        $field = \CUserTypeEntity::GetList([], [
            'ENTITY_ID' => 'HLBLOCK_' . $hlBlockId,
            'FIELD_NAME' => EquipmentField::Type->value,
        ])->Fetch();
        if (!$field) {
            return [];
        }

        $rows = [];
        $enum = \CUserFieldEnum::GetList(['SORT' => 'ASC'], ['USER_FIELD_ID' => $field['ID']]);
        while ($row = $enum->Fetch()) {
            $rows[] = $row;
        }

        self::$cache[$hlBlockId] = $rows;

        return $rows;
    }
}
