<?php

namespace Src\Integrations\YandexMaps\Exceptions;

use Src\Application\Enums\ParseFailureReason;

class YandexMapsEmptyResponseException extends YandexMapsException
{
    public function __construct(string $message = 'Яндекс.Карты вернули пустой ответ по организации.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 502;
    }

    public function failureReason(): ParseFailureReason
    {
        return ParseFailureReason::EmptyResponse;
    }
}
