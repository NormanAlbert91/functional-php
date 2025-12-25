<?php

declare(strict_types=1);

class ImmutableClass
{
    public function __construct(
        public readonly string $name,
    ) {}
}
