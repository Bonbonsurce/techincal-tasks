<?php

namespace Test\Equipment;

use Bitrix\Main\Loader;

final class DealAccess
{
    public static function canRead(int $dealId): bool
    {
        return $dealId > 0
            && Loader::includeModule('crm')
            && \CCrmDeal::CheckReadPermission($dealId);
    }
}
