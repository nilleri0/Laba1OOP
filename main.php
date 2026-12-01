<?php

declare(strict_types=1);

use src\Delivery\Express;
use src\Delivery\Pickup;
use src\Delivery\Standard;
use src\Order\Client;
use src\Order\Item;
use src\Order\Order;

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
echo $standart->name . ': ' . $standart->deliveryPrice() . ' руб.' . PHP_EOL;

$express = new Express();
echo $express->name . ': ' . $express->deliveryPrice() . ' руб.' . PHP_EOL;

$pickup = new Pickup();
echo 'Нужен курьер: ' . ($pickup->needsCourier ? 'да' : 'нет') . PHP_EOL;

$order = new Order(1, new Client('Саша'));
echo ($order->addItem(new Item("Футболка",2000, 1)) ?? 'ok') . PHP_EOL;
echo ($order->addItem(new Item("Шорты",2000, 1)) ?? 'ok') . PHP_EOL;
echo 'Сумма: ' . $order->totalItems() . PHP_EOL;
