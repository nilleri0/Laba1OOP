<?php

namespace src\Delivery;

use src\Order\Order;

abstract class DeliveryMethod
{
    public string $name = '';
    protected int $deliveryCost = 0;

    public function price(): int
    {
        return $this->deliveryCost;
    }
}