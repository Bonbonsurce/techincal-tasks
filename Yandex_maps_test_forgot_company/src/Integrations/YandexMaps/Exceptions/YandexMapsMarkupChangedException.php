<?php

namespace Src\Integrations\YandexMaps\Exceptions;

use Src\Application\Enums\ParseFailureReason;

class YandexMapsMarkupChangedException extends YandexMapsException
{
    public function __construct(string $message = 'Разметка или внутренние запросы Яндекс.Карт изменились, парсер не смог прочитать данные.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 502;
    }

    public function failureReason(): ParseFailureReason
    {
        return ParseFailureReason::MarkupChanged;
    }

    public function isRetryable(): bool
    {
        return false;
    }
}
