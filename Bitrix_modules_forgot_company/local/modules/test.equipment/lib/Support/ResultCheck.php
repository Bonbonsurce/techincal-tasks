<?php

namespace Test\Equipment\Support;

use Bitrix\Main\Result;

final class ResultCheck
{
    public static function assert(Result $result): void
    {
        if (!$result->isSuccess()) {
            throw new \RuntimeException(implode('; ', $result->getErrorMessages()));
        }
    }
}
