<?php

declare(strict_types=1);

function addItem(array $items, int $item): array
{
    array_push($items, $item);
    return $items;
}
