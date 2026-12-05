<?php

namespace Test\Equipment\Install;

use Bitrix\Highloadblock\HighloadBlockLangTable;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Type\DateTime;
use Test\Equipment\Config;
use Test\Equipment\EquipmentField;
use Test\Equipment\EquipmentType;
use Test\Equipment\EquipmentTypes;
use Test\Equipment\OptionKey;
use Test\Equipment\Support\ResultCheck;

final class HighloadBlockSetup
{
    public static function ensure(): int
    {
        $hlBlockId = self::findId() ?? self::create();
        self::ensureFields($hlBlockId);

        return $hlBlockId;
    }

    public static function seed(int $hlBlockId, int $dealId): void
    {
        self::seedDeal(self::dataClass($hlBlockId), $hlBlockId, $dealId, [
            ['type' => EquipmentType::Router, 'name' => 'Keenetic Ultra', 'daysAgo' => 0],
            ['type' => EquipmentType::Laptop, 'name' => 'ThinkPad T14', 'daysAgo' => 2],
            ['type' => EquipmentType::Monitor, 'name' => 'Dell P2422H', 'daysAgo' => 10],
        ]);
    }

    public static function delete(): void
    {
        $hlBlockId = Config::getInt(OptionKey::HlBlockId) ?: (self::findId() ?? 0);
        if ($hlBlockId <= 0) {
            return;
        }

        $row = HighloadBlockTable::getById($hlBlockId)->fetch();
        $tableName = (string)($row['TABLE_NAME'] ?? '');

        $userField = new \CUserTypeEntity();
        $fields = \CUserTypeEntity::GetList([], ['ENTITY_ID' => self::entityId($hlBlockId)]);
        while ($field = $fields->Fetch()) {
            $userField->Delete((int)$field['ID']);
        }

        if ($row) {
            ResultCheck::assert(HighloadBlockTable::delete($hlBlockId));
        }

        $connection = Application::getConnection();
        if ($tableName !== '' && $connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }
    }

    private static function findId(): ?int
    {
        $row = HighloadBlockTable::getList([
            'filter' => ['=NAME' => Config::HL_NAME],
            'select' => ['ID'],
            'limit' => 1,
        ])->fetch();

        return $row ? (int)$row['ID'] : null;
    }

    private static function create(): int
    {
        $result = HighloadBlockTable::add([
            'NAME' => Config::HL_NAME,
            'TABLE_NAME' => Config::HL_TABLE,
        ]);
        ResultCheck::assert($result);
        $hlBlockId = (int)$result->getId();

        foreach (['ru' => Config::HL_TITLE, 'en' => 'Equipment'] as $languageId => $title) {
            ResultCheck::assert(HighloadBlockLangTable::add([
                'ID' => $hlBlockId,
                'LID' => $languageId,
                'NAME' => $title,
            ]));
        }

        return $hlBlockId;
    }

    private static function ensureFields(int $hlBlockId): void
    {
        $entityId = self::entityId($hlBlockId);
        self::addField($entityId, EquipmentField::Name, 'string', 100, 'S', ['SIZE' => 255, 'ROWS' => 1]);
        self::addField($entityId, EquipmentField::Type, 'enumeration', 200, 'I', [
            'DISPLAY' => 'UI',
            'LIST_HEIGHT' => 1,
            'SHOW_NO_VALUE' => 'Y',
        ], self::typeValues());
        self::addField($entityId, EquipmentField::CreatedAt, 'datetime', 300, 'E', ['USE_SECOND' => 'N']);
        self::addField($entityId, EquipmentField::DealId, 'integer', 400, 'I', [
            'SIZE' => 20,
            'MIN_VALUE' => 0,
            'MAX_VALUE' => 0,
        ]);
        self::cleanFieldCache();
    }

    /**
     * @param array<string, mixed> $settings
     * @param array<string, array<string, mixed>> $enumValues
     */
    private static function addField(
        string $entityId,
        EquipmentField $field,
        string $userType,
        int $sort,
        string $showFilter,
        array $settings = [],
        array $enumValues = [],
    ): void {
        $existing = \CUserTypeEntity::GetList([], [
            'ENTITY_ID' => $entityId,
            'FIELD_NAME' => $field->value,
        ])->Fetch();
        if ($existing) {
            return;
        }

        $title = ['ru' => $field->label(), 'en' => $field->label()];
        $fieldId = (new \CUserTypeEntity())->Add([
            'ENTITY_ID' => $entityId,
            'FIELD_NAME' => $field->value,
            'XML_ID' => $field->value,
            'USER_TYPE_ID' => $userType,
            'SORT' => $sort,
            'MULTIPLE' => 'N',
            'MANDATORY' => 'Y',
            'SHOW_FILTER' => $showFilter,
            'SHOW_IN_LIST' => 'Y',
            'EDIT_IN_LIST' => 'Y',
            'IS_SEARCHABLE' => 'N',
            'SETTINGS' => $settings,
            'EDIT_FORM_LABEL' => $title,
            'LIST_COLUMN_LABEL' => $title,
            'LIST_FILTER_LABEL' => $title,
        ]);
        if (!$fieldId) {
            global $APPLICATION;
            $exception = is_object($APPLICATION) ? $APPLICATION->GetException() : null;
            throw new \RuntimeException($exception ? $exception->GetString() : 'Не создано поле ' . $field->value);
        }

        if ($enumValues) {
            (new \CUserFieldEnum())->SetEnumValues((int)$fieldId, $enumValues);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function typeValues(): array
    {
        $values = [];
        foreach (EquipmentType::cases() as $index => $type) {
            $values['n' . $index] = [
                'VALUE' => $type->label(),
                'XML_ID' => $type->value,
                'SORT' => $type->sort(),
                'DEF' => 'N',
            ];
        }

        return $values;
    }

    /**
     * @param class-string $dataClass
     * @param list<array{type: EquipmentType, name: string, daysAgo: int}> $rows
     */
    private static function seedDeal(string $dataClass, int $hlBlockId, int $dealId, array $rows): void
    {
        $dealField = EquipmentField::DealId->value;
        if ($dataClass::getCount(['=' . $dealField => $dealId]) > 0) {
            return;
        }

        foreach ($rows as $row) {
            $created = new DateTime();
            if ($row['daysAgo'] > 0) {
                $created = DateTime::createFromTimestamp($created->getTimestamp() - $row['daysAgo'] * 86400);
            }

            ResultCheck::assert($dataClass::add([
                EquipmentField::Name->value => $row['name'],
                EquipmentField::Type->value => EquipmentTypes::idByXml($hlBlockId, $row['type']),
                EquipmentField::CreatedAt->value => $created,
                $dealField => $dealId,
            ]));
        }
    }

    private static function dataClass(int $hlBlockId): string
    {
        $row = HighloadBlockTable::getById($hlBlockId)->fetch();
        if (!$row) {
            throw new \RuntimeException('HL-блок не найден');
        }

        self::cleanFieldCache();

        return HighloadBlockTable::compileEntity($row)->getDataClass();
    }

    private static function entityId(int $hlBlockId): string
    {
        return 'HLBLOCK_' . $hlBlockId;
    }

    private static function cleanFieldCache(): void
    {
        global $USER_FIELD_MANAGER;
        if (is_object($USER_FIELD_MANAGER)) {
            $USER_FIELD_MANAGER->CleanCache();
        }
    }
}
