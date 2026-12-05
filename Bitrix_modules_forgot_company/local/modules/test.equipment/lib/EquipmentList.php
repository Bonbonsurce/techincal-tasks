<?php

namespace Test\Equipment;

final class EquipmentList
{
    private const LAZYLOAD = '/local/components/test/equipment.list/lazyload.ajax.php';

    public static function gridId(int $dealId): string
    {
        return 'TEST_EQUIPMENT_GRID_' . $dealId;
    }

    public static function filterId(int $dealId): string
    {
        return 'TEST_EQUIPMENT_FILTER_' . $dealId;
    }

    public static function lazyLoadUrl(int $dealId): string
    {
        $siteId = defined('SITE_ID') ? SITE_ID : 's1';

        return self::LAZYLOAD
            . '?DEAL_ID=' . $dealId
            . '&site=' . rawurlencode($siteId)
            . '&' . bitrix_sessid_get();
    }
}
