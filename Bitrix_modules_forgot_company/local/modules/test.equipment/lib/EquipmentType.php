<?php

namespace Test\Equipment;

enum EquipmentType: string
{
    case Router = 'ROUTER';
    case Laptop = 'LAPTOP';
    case Monitor = 'MONITOR';

    public function label(): string
    {
        return match ($this) {
            self::Router => 'Роутер',
            self::Laptop => 'Ноутбук',
            self::Monitor => 'Монитор',
        };
    }

    public function sort(): int
    {
        return match ($this) {
            self::Router => 100,
            self::Laptop => 200,
            self::Monitor => 300,
        };
    }
}
