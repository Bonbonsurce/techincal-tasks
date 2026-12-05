<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Test\Equipment\Install\DemoInstaller;
use Test\Equipment\Integration\Crm\DealCard;
use Test\Equipment\Integration\Crm\Tab;

class test_equipment extends CModule
{
    public $MODULE_ID = 'test.equipment';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME = 'Оборудование: тестовое задание';
    public $MODULE_DESCRIPTION = 'HL-блок оборудования, вкладка смарт-процесса и счётчик в карточке сделки';
    public $PARTNER_NAME = 'Test';
    public $PARTNER_URI = '';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function DoInstall()
    {
        global $APPLICATION;

        if (!$this->installInternal()) {
            return false;
        }

        $APPLICATION->IncludeAdminFile(
            'Установка модуля «Оборудование»',
            __DIR__ . '/step.php'
        );

        return true;
    }

    public function DoUninstall()
    {
        global $APPLICATION;

        try {
            if (!Loader::includeModule($this->MODULE_ID)) {
                throw new \RuntimeException('Не удалось подключить модуль для удаления данных');
            }
            DemoInstaller::uninstall($this->currentUserId());
            $this->UnInstallEvents();
            UnRegisterModule($this->MODULE_ID);
        } catch (\Throwable $exception) {
            $APPLICATION->ThrowException($exception->getMessage());

            return false;
        }

        return true;
    }

    public function InstallEvents()
    {
        $this->eachEventHandler(static function (EventManager $events, string $module, string $event, string $class, string $method, string $moduleId): void {
            $events->registerEventHandler($module, $event, $moduleId, $class, $method);
        });

        return true;
    }

    public function UnInstallEvents()
    {
        $this->eachEventHandler(static function (EventManager $events, string $module, string $event, string $class, string $method, string $moduleId): void {
            $events->unRegisterEventHandler($module, $event, $moduleId, $class, $method);
        });

        return true;
    }

    private function installInternal(): bool
    {
        global $APPLICATION;

        try {
            if (!Loader::includeModule('highloadblock') || !Loader::includeModule('crm')) {
                throw new \RuntimeException('Нужны модули highloadblock и crm. Ставится на коробку Битрикс24.');
            }

            RegisterModule($this->MODULE_ID);
            $this->InstallEvents();
            if (!Loader::includeModule($this->MODULE_ID)) {
                throw new \RuntimeException('Не удалось подключить модуль test.equipment');
            }
            DemoInstaller::install($this->currentUserId());
        } catch (\Throwable $exception) {
            $this->UnInstallEvents();
            UnRegisterModule($this->MODULE_ID);
            $APPLICATION->ThrowException($exception->getMessage());

            return false;
        }

        return true;
    }

    private function eachEventHandler(callable $callback): void
    {
        $events = EventManager::getInstance();
        foreach ($this->eventHandlers() as [$module, $event, $class, $method]) {
            $callback($events, $module, $event, $class, $method, $this->MODULE_ID);
        }
    }

    /**
     * @return list<array{0: string, 1: string, 2: class-string, 3: string}>
     */
    private function eventHandlers(): array
    {
        return [
            ['crm', 'onEntityDetailsTabsInitialized', Tab::class, 'onEntityDetailsTabsInitialized'],
            ['main', 'OnProlog', DealCard::class, 'onProlog'],
        ];
    }

    private function currentUserId(): int
    {
        global $USER;

        return is_object($USER) && (int)$USER->GetID() > 0 ? (int)$USER->GetID() : 1;
    }
}
