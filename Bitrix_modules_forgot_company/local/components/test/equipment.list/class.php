<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\UI\PageNavigation;
use Test\Equipment\DealAccess;
use Test\Equipment\EquipmentField;
use Test\Equipment\EquipmentList;
use Test\Equipment\EquipmentRepository;

class EquipmentListComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($params)
    {
        $params['DEAL_ID'] = (int)($params['DEAL_ID'] ?? 0);

        return $params;
    }

    public function executeComponent()
    {
        $dealId = (int)$this->arParams['DEAL_ID'];
        $this->arResult['DEAL_ID'] = $dealId;

        if (!Loader::includeModule('test.equipment')) {
            $this->fail('Модуль test.equipment не установлен.');

            return;
        }

        $this->arResult['GRID_ID'] = EquipmentList::gridId($dealId);
        $this->arResult['FILTER_ID'] = EquipmentList::filterId($dealId);
        $this->arResult['AJAX_URL'] = EquipmentList::lazyLoadUrl($dealId);

        if ($dealId <= 0) {
            $this->fail('У элемента смарт-процесса нет связанной сделки.');

            return;
        }
        if (!DealAccess::canRead($dealId)) {
            $this->fail('Нет доступа к сделке.');

            return;
        }

        $dataClass = EquipmentRepository::getDataClass();
        if ($dataClass === null) {
            $this->fail('HL-блок «Оборудование» не найден.');

            return;
        }

        $typeMap = EquipmentRepository::getTypeMap();
        $filterFields = $this->filterFields($typeMap);
        $filter = ['=' . EquipmentField::DealId->value => $dealId];
        $this->applyUiFilter($filter, $this->uiFilter($filterFields));

        $gridOptions = new GridOptions($this->arResult['GRID_ID']);
        $nav = new PageNavigation($this->arResult['GRID_ID']);
        $nav->allowAllRecords(false)
            ->setPageSize($this->pageSize($gridOptions))
            ->initFromUri();

        $total = (int)$dataClass::getCount($filter);
        $nav->setRecordCount($total);

        $this->arResult['FILTER'] = $filterFields;
        $this->arResult['COLUMNS'] = $this->columns();
        $this->arResult['ROWS'] = $this->rows($dataClass, $filter, $this->order($gridOptions), $nav, $typeMap);
        $this->arResult['TOTAL'] = $total;
        $this->arResult['NAV'] = $nav;
        $this->includeComponentTemplate();
    }

    private function fail(string $message): void
    {
        $this->arResult['ERROR'] = $message;
        $this->includeComponentTemplate();
    }

    /**
     * @param array<int, string> $typeMap
     * @return list<array<string, mixed>>
     */
    private function filterFields(array $typeMap): array
    {
        $items = [];
        foreach ($typeMap as $id => $label) {
            $items[(string)$id] = $label;
        }

        return [
            $this->filterField(EquipmentField::Name, 'string'),
            $this->filterField(EquipmentField::Type, 'list', [
                'items' => $items,
                'params' => ['multiple' => 'Y'],
            ]),
            $this->filterField(EquipmentField::CreatedAt, 'date'),
        ];
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private function filterField(EquipmentField $field, string $type, array $extra = []): array
    {
        return array_merge([
            'id' => $field->value,
            'name' => $field->label(),
            'type' => $type,
            'default' => true,
        ], $extra);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function columns(): array
    {
        $columns = [];
        foreach (EquipmentField::cases() as $field) {
            $columns[] = [
                'id' => $field->value,
                'name' => $field->label(),
                'sort' => $field->value,
                'default' => true,
            ];
        }

        return $columns;
    }

    /**
     * @param list<array<string, mixed>> $filterFields
     * @return array<string, mixed>
     */
    private function uiFilter(array $filterFields): array
    {
        $filterData = (new FilterOptions($this->arResult['FILTER_ID']))->getFilter($filterFields);

        return is_array($filterData) ? $filterData : [];
    }

    /**
     * @param array<string, mixed> $filter
     * @param array<string, mixed> $filterData
     */
    private function applyUiFilter(array &$filter, array $filterData): void
    {
        $name = trim((string)($filterData[EquipmentField::Name->value] ?? ''));
        if ($name === '' && !empty($filterData['FIND'])) {
            $name = trim((string)$filterData['FIND']);
        }
        if ($name !== '') {
            $filter['%' . EquipmentField::Name->value] = $name;
        }

        if (!empty($filterData[EquipmentField::Type->value])) {
            $typeIds = array_values(array_filter(array_map('intval', (array)$filterData[EquipmentField::Type->value])));
            if ($typeIds) {
                $filter['@' . EquipmentField::Type->value] = $typeIds;
            }
        }

        $createdAt = EquipmentField::CreatedAt->value;
        $from = $this->parseDate((string)($filterData[$createdAt . '_from'] ?? ''));
        $to = $this->parseDate((string)($filterData[$createdAt . '_to'] ?? ''));
        if ($from !== null) {
            $filter['>=' . $createdAt] = $from;
        }
        if ($to !== null) {
            $filter['<=' . $createdAt] = $to;
        }
    }

    private function parseDate(string $value): ?DateTime
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        try {
            return new DateTime($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function pageSize(GridOptions $gridOptions): int
    {
        $navParams = $gridOptions->getNavParams(['nPageSize' => 10]);
        $pageSize = (int)($navParams['nPageSize'] ?? 10);

        return ($pageSize > 0 && $pageSize <= 100) ? $pageSize : 10;
    }

    /**
     * @return array<string, string>
     */
    private function order(GridOptions $gridOptions): array
    {
        $allowed = array_fill_keys(
            array_map(static fn (EquipmentField $field): string => $field->value, EquipmentField::cases()),
            true
        );
        $allowed['ID'] = true;

        $sorting = $gridOptions->getSorting([
            'sort' => ['ID' => 'DESC'],
            'vars' => ['by' => 'by', 'order' => 'order'],
        ]);
        $requested = is_array($sorting['sort'] ?? null) ? $sorting['sort'] : [];

        $order = [];
        foreach ($requested as $field => $direction) {
            if (!isset($allowed[$field])) {
                continue;
            }
            $order[$field] = strtoupper((string)$direction) === 'ASC' ? 'ASC' : 'DESC';
        }

        return $order ?: ['ID' => 'DESC'];
    }

    /**
     * @param class-string $dataClass
     * @param array<string, mixed> $filter
     * @param array<string, string> $order
     * @param array<int, string> $typeMap
     * @return list<array<string, mixed>>
     */
    private function rows(string $dataClass, array $filter, array $order, PageNavigation $nav, array $typeMap): array
    {
        $rows = [];
        $list = $dataClass::getList([
            'filter' => $filter,
            'select' => array_merge(['ID'], array_map(
                static fn (EquipmentField $field): string => $field->value,
                EquipmentField::cases()
            )),
            'order' => $order,
            'offset' => $nav->getOffset(),
            'limit' => $nav->getLimit(),
        ]);

        while ($row = $list->fetch()) {
            $display = [
                EquipmentField::Name->value => (string)$row[EquipmentField::Name->value],
                EquipmentField::Type->value => $typeMap[(int)$row[EquipmentField::Type->value]] ?? '',
                EquipmentField::CreatedAt->value => $this->formatCreated($row[EquipmentField::CreatedAt->value] ?? null),
                EquipmentField::DealId->value => (int)$row[EquipmentField::DealId->value],
            ];
            $rows[] = [
                'id' => (int)$row['ID'],
                'data' => $display,
                'columns' => $display,
            ];
        }

        return $rows;
    }

    private function formatCreated(mixed $value): string
    {
        if ($value instanceof DateTime) {
            return $value->toUserTime()->format('d.m.Y H:i');
        }

        return is_scalar($value) ? (string)$value : '';
    }
}
