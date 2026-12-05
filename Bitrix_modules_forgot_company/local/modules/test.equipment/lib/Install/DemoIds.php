<?php

namespace Test\Equipment\Install;

final class DemoIds
{
    public function __construct(
        public readonly int $entityTypeId,
        public readonly int $dealId,
        public readonly int $itemId,
    ) {
    }
}
