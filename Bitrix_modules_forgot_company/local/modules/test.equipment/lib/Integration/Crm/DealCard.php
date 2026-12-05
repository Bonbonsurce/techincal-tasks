<?php

namespace Test\Equipment\Integration\Crm;

use Bitrix\Main\Loader;
use Bitrix\Main\Page\Asset;
use Test\Equipment\Config;

final class DealCard
{
    private const EXTENSION = 'test.equipment.dealfield';

    public static function onProlog(): void
    {
        if (!Loader::includeModule('crm')) {
            return;
        }

        global $APPLICATION, $USER;
        $page = is_object($APPLICATION) ? (string)$APPLICATION->GetCurPage(false) : '';
        if (!preg_match('#/crm/deal/details/(\d+)#', $page, $matches)) {
            return;
        }

        $extension = \CUtil::PhpToJSObject(self::EXTENSION);
        $payload = \CUtil::PhpToJSObject([
            'dealId' => (int)$matches[1],
            'highlight' => is_object($USER) && (int)$USER->GetID() === Config::HIGHLIGHT_USER_ID,
        ]);

        Asset::getInstance()->addString(
            '<script>BX.ready(function(){BX.loadExt(' . $extension . ').then(function(){BX.TestEquipment.DealField.boot(' . $payload . ');});});</script>'
        );
    }
}
