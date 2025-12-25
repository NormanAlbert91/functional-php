<?php

declare(strict_types=1);

function testReassignment(): int
{
    $value = 1;
    $value = 2; // This should trigger an error

    return $value;
}
