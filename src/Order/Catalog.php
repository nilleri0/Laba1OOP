<?php

declare(strict_types=1);

namespace src\Order;

class Catalog
{
    private const PRODUCTS = [['Футболка', 2500], ['Штаны', 5000], ['Кофта', 7000]];

    public function getProducts(): array
    {
        return self::PRODUCTS;
    }
}