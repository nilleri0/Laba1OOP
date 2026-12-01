<?php

namespace src\Delivery;

use src\Order\Order;

abstract class DeliveryMethod
{
    public string $name = '';
    protected int $deliveryCost = 0;
    protected string $deliveryTime = '';
    public bool  $needsCourier = true;

    public function deliveryPrice(): int
    {
        return $this->deliveryCost;
    }

    public function getDeliveryTime(): string{
        return $this->deliveryTime;
    }
}