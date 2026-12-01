<?php

namespace src\Delivery;

class Standard extends DeliveryMethod
{
    public string $name = 'Стандартная доставка';
    protected int $deliveryCost = 200;
}