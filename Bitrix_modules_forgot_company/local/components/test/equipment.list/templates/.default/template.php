<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
/** @global CMain $APPLICATION */

if (!empty($arResult['ERROR'])) {
    ShowError($arResult['ERROR']);
    return;
}

$gridId = (string)$arResult['GRID_ID'];
$filterId = (string)$arResult['FILTER_ID'];

$APPLICATION->IncludeComponent('bitrix:main.ui.filter', '', [
    'FILTER_ID' => $filterId,
    'GRID_ID' => $gridId,
    'FILTER' => $arResult['FILTER'],
    'ENABLE_LIVE_SEARCH' => true,
    'ENABLE_LABEL' => true,
]);

$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
    'GRID_ID' => $gridId,
    'COLUMNS' => $arResult['COLUMNS'],
    'ROWS' => $arResult['ROWS'],
    'NAV_OBJECT' => $arResult['NAV'],
    'TOTAL_ROWS_COUNT' => (int)$arResult['TOTAL'],
    'SHOW_ROW_CHECKBOXES' => false,
    'SHOW_CHECK_ALL_CHECKBOXES' => false,
    'SHOW_ROW_ACTIONS_MENU' => false,
    'SHOW_SELECTED_COUNTER' => false,
    'SHOW_ACTION_PANEL' => false,
]);
?>
<script src="<?= htmlspecialcharsbx($this->GetFolder() . '/grid.js') ?>"></script>
<script>
BX.ready(function () {
    BX.TestEquipment.Grid.bind(
        <?= CUtil::PhpToJSObject($gridId) ?>,
        <?= CUtil::PhpToJSObject((string)$arResult['AJAX_URL']) ?>
    );
});
</script>
