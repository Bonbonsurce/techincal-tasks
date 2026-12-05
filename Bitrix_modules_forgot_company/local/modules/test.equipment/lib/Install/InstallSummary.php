<?php

namespace Test\Equipment\Install;

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Uri;
use Test\Equipment\Config;
use Test\Equipment\OptionKey;

final class InstallSummary
{
    public function __construct(
        public readonly int $hlId,
        public readonly string $hlUrl,
        public readonly int $dealId,
        public readonly string $dealUrl,
        public readonly int $entityTypeId,
        public readonly int $itemId,
        public readonly string $itemUrl,
    ) {
    }

    public static function load(): self
    {
        $hlId = Config::getInt(OptionKey::HlBlockId);
        $dealId = Config::getInt(OptionKey::DemoDealId);
        $entityTypeId = Config::getInt(OptionKey::SmartProcessEntityTypeId);
        $itemId = Config::getInt(OptionKey::DemoItemId);

        return new self(
            $hlId,
            $hlId > 0 ? '/bitrix/admin/highloadblock_rows_list.php?ENTITY_ID=' . $hlId . '&lang=ru' : '',
            $dealId,
            self::dealUrl($dealId),
            $entityTypeId,
            $itemId,
            self::itemUrl($entityTypeId, $itemId),
        );
    }

    private static function dealUrl(int $dealId): string
    {
        return $dealId > 0 ? '/crm/deal/details/' . $dealId . '/' : '';
    }

    private static function itemUrl(int $entityTypeId, int $itemId): string
    {
        if ($entityTypeId <= 0 || $itemId <= 0 || !Loader::includeModule('crm')) {
            return '';
        }

        $uri = Container::getInstance()->getRouter()->getItemDetailUrl($entityTypeId, $itemId);

        return $uri instanceof Uri ? $uri->getUri() : '';
    }
}
