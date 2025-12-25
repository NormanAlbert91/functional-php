<?php

declare(strict_types=1);

function doubleAll(array $items): array
{
    return array_map(fn(int $x): int => $x * 2, $items);
}
