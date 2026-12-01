<?php

namespace src\Order;

class Courier
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = trim($name);
    }
}