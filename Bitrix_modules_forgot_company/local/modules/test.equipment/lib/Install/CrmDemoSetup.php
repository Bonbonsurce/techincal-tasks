<?php

namespace Test\Equipment\Install;

use Bitrix\Crm\Item;
use Bitrix\Crm\Relation;
use Bitrix\Crm\RelationIdentifier;
use Bitrix\Crm\Restriction\RestrictionManager;
use Bitrix\Crm\Service\Container;
use Bitrix\Crm\Service\Context;
use Bitrix\Crm\Service\Factory;
use Bitrix\Crm\Service\ParentFieldManager;
use Test\Equipment\Config;
use Test\Equipment\Support\ResultCheck;

final class CrmDemoSetup
{
    public static function ensure(int $userId): DemoIds
    {
        $entityTypeId = self::ensureSmartProcess($userId);
        $dealId = self::ensureDeal($userId, Config::DEMO_DEAL_XML_ID, Config::DEMO_DEAL_TITLE);

        return new DemoIds(
            $entityTypeId,
            $dealId,
            self::ensureSmartItem($userId, $entityTypeId, $dealId),
        );
    }

    public static function delete(int $userId): void
    {
        self::deleteSmartProcess($userId);
        self::deleteDemoDeals($userId);
    }

    private static function ensureSmartProcess(int $userId): int
    {
        $ids = Config::findSmartProcessIds();
        if (count($ids) > 1) {
            throw new \RuntimeException('Найдено несколько смарт-процессов с кодом ' . Config::SMART_PROCESS_CODE);
        }
        if (count($ids) === 1) {
            self::ensureRelation($ids[0]);

            return $ids[0];
        }

        $container = Container::getInstance();
        if (!$container->getUserPermissions($userId)->dynamicType()->canAdd()) {
            throw new \RuntimeException('Нет права создавать смарт-процессы');
        }

        $restriction = RestrictionManager::getDynamicTypesLimitRestriction();
        if ($restriction->isCreateTypeRestricted()) {
            $error = $restriction->getCreateTypeRestrictedError();
            throw new \RuntimeException($error ? $error->getMessage() : 'Лимит смарт-процессов исчерпан');
        }

        $typeDataClass = $container->getDynamicTypeDataClass();
        $name = $typeDataClass::generateName(Config::SMART_PROCESS_TITLE);
        if (!is_string($name) || $name === '') {
            throw new \RuntimeException('Не удалось сформировать имя смарт-процесса');
        }

        $type = $typeDataClass::createObject();
        $type->setTitle(Config::SMART_PROCESS_TITLE);
        $type->setName($name);
        $type->setCode(Config::SMART_PROCESS_CODE);
        $type->setCreatedBy($userId);
        $type->setIsStagesEnabled(true);
        $type->setIsClientEnabled(false);
        ResultCheck::assert($type->save());

        $entityTypeId = (int)$type->getEntityTypeId();
        self::ensureRelation($entityTypeId);

        return $entityTypeId;
    }

    private static function ensureRelation(int $entityTypeId): void
    {
        $relationManager = Container::getInstance()->getRelationManager();
        $identifier = new RelationIdentifier(\CCrmOwnerType::Deal, $entityTypeId);
        if ($relationManager->areTypesBound($identifier)) {
            return;
        }

        ResultCheck::assert($relationManager->bindTypes(
            Relation::create(\CCrmOwnerType::Deal, $entityTypeId, true)
        ));
    }

    private static function ensureDeal(int $userId, string $xmlId, string $title): int
    {
        $factory = self::factory(\CCrmOwnerType::Deal);
        $existingId = self::findItemId($factory, $xmlId);
        if ($existingId > 0) {
            return $existingId;
        }

        $deal = $factory->createItem();
        $deal->set(Item::FIELD_NAME_TITLE, $title);
        $deal->set(Item::FIELD_NAME_XML_ID, $xmlId);
        $deal->set('ASSIGNED_BY_ID', $userId);
        $deal->set('OPENED', 'Y');
        if ($factory->setStartStageIdPermittedForUser($deal, $userId) === null) {
            throw new \RuntimeException('Нет доступной начальной стадии сделки');
        }

        self::save($factory, $deal, $userId, false);

        return (int)$deal->getId();
    }

    private static function ensureSmartItem(int $userId, int $entityTypeId, int $dealId): int
    {
        $factory = self::factory($entityTypeId);
        $existingId = self::findItemId($factory, Config::DEMO_ITEM_XML_ID);
        if ($existingId > 0) {
            return $existingId;
        }

        $category = $factory->getDefaultCategory();
        if ($category === null) {
            throw new \RuntimeException('У смарт-процесса нет направления по умолчанию');
        }

        $item = $factory->createItem();
        $item->set(Item::FIELD_NAME_TITLE, Config::DEMO_ITEM_TITLE);
        $item->set(Item::FIELD_NAME_XML_ID, Config::DEMO_ITEM_XML_ID);
        $item->set(Item::FIELD_NAME_CATEGORY_ID, $category->getId());
        $item->set('ASSIGNED_BY_ID', $userId);
        $item->set(ParentFieldManager::getParentFieldName(\CCrmOwnerType::Deal), $dealId);
        self::assignFirstOpenStage($factory, $item, (int)$category->getId());
        self::save($factory, $item, $userId, true);

        return (int)$item->getId();
    }

    private static function assignFirstOpenStage(Factory $factory, Item $item, int $categoryId): void
    {
        if (!$factory->isStagesEnabled()) {
            return;
        }

        $stages = $factory->getStages($categoryId);
        if (!is_iterable($stages)) {
            return;
        }

        foreach ($stages as $stage) {
            $semantics = (string)$stage->getSemantics();
            if ($semantics !== '' && $semantics !== 'process') {
                continue;
            }
            $item->setStageId($stage->getStatusId());

            return;
        }
    }

    private static function deleteSmartProcess(int $userId): void
    {
        $entityTypeId = Config::getSmartProcessEntityTypeId();
        if ($entityTypeId <= 0) {
            return;
        }

        $factory = Container::getInstance()->getFactory($entityTypeId);
        if ($factory !== null) {
            self::deleteItems($factory, $userId);
        }

        $type = Container::getInstance()->getTypeByEntityTypeId($entityTypeId);
        if ($type !== null) {
            ResultCheck::assert($type->delete());
        }
    }

    private static function deleteDemoDeals(int $userId): void
    {
        $factory = Container::getInstance()->getFactory(\CCrmOwnerType::Deal);
        if ($factory === null) {
            return;
        }

        $items = $factory->getItems([
            'filter' => ['=XML_ID' => Config::DEMO_DEAL_XML_ID],
            'select' => ['ID', 'XML_ID'],
        ]);
        foreach ($items as $item) {
            self::deleteItem($factory, $item, $userId);
        }
    }

    private static function deleteItems(Factory $factory, int $userId): void
    {
        do {
            $items = $factory->getItems(['select' => ['ID'], 'limit' => 50]);
            if (!$items) {
                return;
            }
            foreach ($items as $item) {
                self::deleteItem($factory, $item, $userId);
            }
        } while (true);
    }

    private static function deleteItem(Factory $factory, Item $item, int $userId): void
    {
        $operation = $factory->getDeleteOperation($item, (new Context())->setUserId($userId));
        ResultCheck::assert($operation->disableCheckAccess()->launch());
    }

    private static function save(Factory $factory, Item $item, int $userId, bool $skipAccessCheck): void
    {
        $operation = $factory->getAddOperation($item, (new Context())->setUserId($userId));
        if ($skipAccessCheck) {
            $operation->disableCheckAccess();
        }
        ResultCheck::assert($operation->launch());
    }

    private static function findItemId(Factory $factory, string $xmlId): int
    {
        $items = $factory->getItems([
            'filter' => ['=XML_ID' => $xmlId],
            'select' => ['ID'],
            'limit' => 1,
        ]);

        return $items ? (int)$items[0]->getId() : 0;
    }

    private static function factory(int $entityTypeId): Factory
    {
        $factory = Container::getInstance()->getFactory($entityTypeId);
        if ($factory === null) {
            throw new \RuntimeException('Фабрика CRM недоступна для типа ' . $entityTypeId);
        }

        return $factory;
    }
}
