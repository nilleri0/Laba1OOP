<?php

namespace src\Order;

class Client
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = trim($name);
    }

}