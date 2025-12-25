<?php

declare(strict_types=1);

function testCompoundAssignment(): int
{
    $counter = 0;
    $counter += 1; // This should trigger an error

    return $counter;
}
