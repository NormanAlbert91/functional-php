<?php

declare(strict_types=1);

function getConfig(): string
{
    global $config;
    return $config['key'];
}
