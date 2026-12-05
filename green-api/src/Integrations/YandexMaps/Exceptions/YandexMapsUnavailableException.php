<?php

namespace Src\Integrations\YandexMaps\Exceptions;

use Src\Application\Enums\ParseFailureReason;

class YandexMapsUnavailableException extends YandexMapsException
{
    public function __construct(string $message = 'Страница организации в Яндекс.Картах недоступна.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 502;
    }

    public function failureReason(): ParseFailureReason
    {
        return ParseFailureReason::Unavailable;
    }
}
