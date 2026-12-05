<?php

namespace Src\Integrations\YandexMaps\Contracts;

use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Integrations\YandexMaps\DTOs\ParsedOrganization;

interface YandexMapsParserInterface
{
    public function parse(YandexOrganizationUrl $url): ParsedOrganization;
}
