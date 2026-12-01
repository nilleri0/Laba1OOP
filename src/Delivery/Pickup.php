<?php

namespace src\Delivery;

class Pickup extends DeliveryMethod
{
    public string $name = 'Самовывоз';
    protected int $deliveryCost = 0;
    public bool $needsCourier = false;
}
