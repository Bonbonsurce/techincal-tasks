<?php

define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('NO_AGENT_CHECK', true);
define('PUBLIC_AJAX_MODE', true);
define('DisableEventsCheck', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (!check_bitrix_sessid()) {
    echo 'Сессия истекла, обновите карточку';
    \CMain::FinalActions();
    return;
}

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$params = $request->get('PARAMS');
$dealId = (int)$request->get('DEAL_ID');
if (is_array($params) && isset($params['DEAL_ID'])) {
    $dealId = (int)$params['DEAL_ID'];
}

$template = $request->get('TEMPLATE');
if (!is_string($template)) {
    $template = '';
}

global $APPLICATION;
$APPLICATION->ShowAjaxHead();
$APPLICATION->IncludeComponent(
    'test:equipment.list',
    $template,
    [
        'DEAL_ID' => $dealId,
    ]
);

\CMain::FinalActions();
