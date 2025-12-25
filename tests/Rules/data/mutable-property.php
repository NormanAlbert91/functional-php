<?php

declare(strict_types=1);

class MutableClass
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
