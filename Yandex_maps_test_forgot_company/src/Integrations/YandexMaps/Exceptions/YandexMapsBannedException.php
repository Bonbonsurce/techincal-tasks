<?php

namespace Src\Integrations\YandexMaps\Exceptions;

use Src\Application\Enums\ParseFailureReason;

class YandexMapsBannedException extends YandexMapsException
{
    public function __construct(string $message = 'Запросы к Яндекс.Картам заблокированы. Нужно снизить частоту или сменить исходящий адрес.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 503;
    }

    public function failureReason(): ParseFailureReason
    {
        return ParseFailureReason::Banned;
    }

    public function isRetryable(): bool
    {
        return false;
    }
}
