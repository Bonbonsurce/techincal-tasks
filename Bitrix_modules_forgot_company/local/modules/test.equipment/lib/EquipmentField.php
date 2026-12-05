<?php

namespace Test\Equipment;

enum EquipmentField: string
{
    case Name = 'UF_NAME';
    case Type = 'UF_TYPE';
    case CreatedAt = 'UF_CREATED_TIME';
    case DealId = 'UF_DEAL_ID';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'Название',
            self::Type => 'Тип оборудования',
            self::CreatedAt => 'Дата создания',
            self::DealId => 'ID сделки',
        };
    }
}
