<?php

declare(strict_types=1);

use src\Delivery\Express;
use src\Delivery\Pickup;
use src\Delivery\Standard;

require_once __DIR__ . '/src/Delivery/DeliveryMethod.php';
require_once __DIR__ . '/src/Delivery/Standard.php';
require_once __DIR__ . '/src/Delivery/Express.php';
require_once __DIR__ . '/src/Delivery/Pickup.php';
require_once __DIR__ . '/src/Order/Client.php';
require_once __DIR__ . '/src/Order/Courier.php';
require_once __DIR__ . '/src/Order/Item.php';
require_once __DIR__ . '/src/Order/Order.php';
require_once __DIR__ . '/src/Order/OrderService.php';
require_once __DIR__ . '/src/ConsoleApp.php';

$standart = new Standard();
echo $standart->name . ': ' . $standart->price() . ' руб.' . PHP_EOL;

$express = new Express();
echo $express->name . ': ' . $express->price() . ' руб.' . PHP_EOL;

$pickup = new Pickup();
echo 'Нужен курьер: ' . ($pickup->needsCourier ? 'да' : 'нет') . PHP_EOL;
