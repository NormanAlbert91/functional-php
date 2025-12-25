<?php

declare(strict_types=1);

function add(int $a, int $b): int
{
    return $a + $b;
}

function multiply(int $a, int $b): int
{
    return $a * $b;
}

$sum = array_sum([1, 2, 3]);
$mapped = array_map(fn(int $x): int => $x * 2, [1, 2, 3]);
