<?php

namespace Test\Equipment\Install;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Test\Equipment\Config;
use Test\Equipment\OptionKey;

final class DemoInstaller
{
    public static function install(int $userId): void
    {
        self::requireModules();

        $hlBlockId = HighloadBlockSetup::ensure();
        $demo = CrmDemoSetup::ensure($userId);
        HighloadBlockSetup::seed($hlBlockId, $demo->dealId);

        Config::setInt(OptionKey::HlBlockId, $hlBlockId);
        Config::setInt(OptionKey::SmartProcessEntityTypeId, $demo->entityTypeId);
        Config::setInt(OptionKey::DemoDealId, $demo->dealId);
        Config::setInt(OptionKey::DemoItemId, $demo->itemId);
    }

    public static function uninstall(int $userId): void
    {
        self::requireModules();
        CrmDemoSetup::delete($userId);
        HighloadBlockSetup::delete();
        Option::delete(Config::MODULE_ID);
    }

    private static function requireModules(): void
    {
        if (Loader::includeModule('highloadblock') && Loader::includeModule('crm')) {
            return;
        }

        throw new \RuntimeException('Нужны модули highloadblock и crm. Ставится на коробку Битрикс24.');
    }
}
