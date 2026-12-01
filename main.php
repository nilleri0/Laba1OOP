<?php

declare(strict_types=1);

use src\Delivery\Express;
use src\Delivery\Pickup;
use src\Delivery\Standard;
use src\Order\Client;
use src\Order\Item;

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

$client = new Client('   Саша');
$item = new Item('Футболка ERD', 25000, 1);
echo "$client->name" . PHP_EOL;
echo $item->name . ': ' . $item->price . ' руб. ' . 'Колво: ' . $item->count . PHP_EOL;
