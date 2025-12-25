<?php

declare(strict_types=1);

function increment(int &$value): int
{
    $value++;
    return $value;
}
