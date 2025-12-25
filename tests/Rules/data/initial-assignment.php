<?php

declare(strict_types=1);

function testInitialAssignment(): int
{
    $a = 1;
    $b = 2;
    $c = $a + $b;

    return $c;
}
