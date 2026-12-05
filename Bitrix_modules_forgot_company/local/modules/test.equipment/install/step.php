<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Test\Equipment\Config;
use Test\Equipment\Install\InstallSummary;

Loader::includeModule(Config::MODULE_ID);
$summary = InstallSummary::load();

echo \CAdminMessage::ShowNote('Модуль установлен.');
include __DIR__ . '/summary.php';
?>
<form action="/bitrix/admin/partner_modules.php">
    <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
    <input type="submit" value="В список модулей">
</form>
