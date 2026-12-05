<?php

namespace Src\Application\Exceptions;

class InvalidYandexUrlException extends ApplicationException
{
    public function __construct(string $message = 'Ссылка не похожа на карточку организации в Яндекс.Картах.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 422;
    }
}
