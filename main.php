<?php

declare(strict_types=1);

use src\ConsoleApp;
use src\Delivery\Express;
use src\Delivery\Pickup;
use src\Delivery\Standard;
use src\Order\Client;
use src\Order\Courier;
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

$menu = new ConsoleApp();
$menu->run();