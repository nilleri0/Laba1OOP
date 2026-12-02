<?php

declare(strict_types=1);

namespace src;

use src\Delivery\DeliveryMethod;
use src\Delivery\Express;
use src\Delivery\Pickup;
use src\Delivery\Standard;
use src\Order\Catalog;
use src\Order\Client;
use src\Order\Courier;
use src\Order\Item;
use src\Order\Order;
use src\Order\OrderService;

class ConsoleApp
{
    private const MENU = [
        'Создать заказ',
        'Показать заказы',
        'Выбрать доставку',
        'Назначить курьера',
        'Перевести в следующий статус',
        'Выход',
    ];

    private OrderService $service;
    private Catalog $catalog;
    private array $couriers;
    private array $methods;

    public function __construct()
    {
        $this->service = new OrderService();
        $this->catalog = new Catalog();
        $this->couriers = [new Courier('Настя'), new Courier('Тимур'), new Courier('Умид')];
        $this->methods = [new Standard(), new Express(), new Pickup()];
    }

    public function run(): void
    {
        while (true) {
            echo PHP_EOL . 'Служба доставки' . PHP_EOL;
            $action = $this->choose(self::MENU);
            if ($action === 5) {
                break;
            }
            if ($action === 0) {
                [$order, $error] = $this->createOrder();
                echo ($error ?? $order->details()) . PHP_EOL;
            } elseif ($action === 1) {
                if (count($this->service->orders) === 0) {
                    echo 'Пока нет заказов.' . PHP_EOL;
                }
                foreach ($this->service->orders as $order) {
                    echo $order->details() . PHP_EOL;
                }
            } elseif (count($this->service->orders) === 0) {
                echo 'Пока нет заказов.' . PHP_EOL;
            } elseif ($action === 2) {
                $order = $this->selectOrder();
                $error = $this->chooseDelivery($order);
                echo ($error ?? $order->details()) . PHP_EOL;
            } elseif ($action === 3) {
                $order = $this->selectOrder();
                $names = array_map(fn(Courier $courier): string => $courier->name, $this->couriers);
                $error = $order->assign($this->couriers[$this->choose($names)]);
                echo ($error ?? $order->details()) . PHP_EOL;
            } elseif ($action === 4) {
                $order = $this->selectOrder();
                $error = $order->advance();
                echo ($error ?? $order->details()) . PHP_EOL;
            }
        }
    }

    private function readLine(string $message): string
    {
        echo $message;
        $line = fgets(STDIN);
        if ($line === false) {
            echo PHP_EOL;
            exit(0);
        }
        return trim($line);
    }

    private function number(string $message, int $minimum, ?int $maximum = null): int
    {
        while (true) {
            $value = filter_var($this->readLine($message), FILTER_VALIDATE_INT);
            if ($value === false) {
                echo 'Введите целое число' . PHP_EOL;
                continue;
            }
            if ($value >= $minimum && ($maximum === null || $value <= $maximum)) {
                return $value;
            }
            if ($maximum === null) {
                echo "Введите число от {$minimum}." . PHP_EOL;
            } else {
                echo "Введите число от {$minimum} до {$maximum}." . PHP_EOL;
            }
        }
    }

    private function choose(array $options): int
    {
        foreach ($options as $index => $label) {
            echo ($index + 1) . ". {$label}" . PHP_EOL;
        }
        return $this->number('Ваш выбор: ', 1, count($options)) - 1;
    }

    private function createOrder(): array
    {
        $name = $this->readLine('Имя клиента: ');
        while ($name === '') {
            echo 'Введите имя клиента' . PHP_EOL;
            $name = $this->readLine('Имя клиента: ');
        }
        $client = new Client($name);
        $items = [];
        $products = $this->catalog->getProducts();

        foreach ($products as $index => [$productName, $price]) {
            echo ($index + 1) . ". {$productName} - {$price} руб." . PHP_EOL;
        }
        echo 'Введите 0, чтобы закончить выбор' . PHP_EOL;

        while (true) {
            $index = $this->number('Номер товара: ', 0, count($products));
            if ($index !== 0) {
                [$productName, $price] = $products[$index - 1];
                $count = $this->number('Количество: ', 0);
                if ($count > 0) {
                    $items[] = new Item($productName, $price, $count);
                    continue;
                }
            }
            if (count($items) > 0) {
                break;
            }
            return [null, 'Создание заказа отменено'];
        }
        return $this->service->create($client, $items);
    }

    private function selectOrder(): Order
    {
        $index = $this->number('Номер заказа: ', 1, count($this->service->orders));
        return $this->service->orders[$index - 1];
    }

    private function chooseDelivery(Order $order): ?string
    {
        $names = array_map(fn(DeliveryMethod $deliveryMethod): string => $deliveryMethod->name, $this->methods);
        $method = $this->methods[$this->choose($names)];
        $address = '';
        if ($method->needsCourier) {
            $address = $this->readLine('Адрес доставки: ');
        }
        return $order->setDelivery($method, $address);
    }
}
