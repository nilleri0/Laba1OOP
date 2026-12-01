<?php

namespace src\Order;

class Item
{
    public string $name;
    public int $price;
    public int $count;

    public function __construct(string $name, int $price, int $count)
    {
        $this->name = $name;
        $this->price = $price;
        $this->count = $count;

    }

    /**
     * @return int
     */
    public function cost(): int
    {
        return $this->price * $this->count;
    }
}