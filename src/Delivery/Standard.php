<?php

namespace src\Delivery;

class Standard extends DeliveryMethod
{
    public string $name = 'Стандартная доставка';
    protected int $deliveryCost = 199;
    protected string $deliveryTime = 'На следующий день';
}