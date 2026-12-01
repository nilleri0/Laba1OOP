<?php

namespace src\Delivery;

class Express extends DeliveryMethod
{
    public string $name = 'Экспресс доставка';
    protected int $deliveryCost = 499;
    protected string $deliveryTime = 'В течении двух часов';

}