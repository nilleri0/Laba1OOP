<?php

namespace src;

use src\Order\Catalog;
use src\Order\Client;
use src\Order\OrderService;
use src\Order\Item;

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

    public function __construct()
    {
        $this->service = new OrderService();
        $this->catalog = new Catalog();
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
            }
        }
    }


    private
    function readLine(string $message): string
    {
        echo $message;
        $line = fgets(STDIN);
        if ($line === false) {
            echo PHP_EOL;
            exit(0);
        }
        return trim($line);


    }

    private
    function number(string $message, int $minimum, ?int $maximum = null): int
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
        while ($name === ''){
            echo 'Введите имя клиента' . PHP_EOL;
            $name = $this->readLine('Имя клиента: ');
        }
        $client = new Client($name);
        $items = [];
        $products = $this->catalog->getProducts();
        foreach ($products as $index => [$productName, $price]) {
            echo ($index + 1) . ". {$productName} - {$price} . ' ' . руб." . PHP_EOL;

        }
        echo 'Введите 0 чтобы закончить выбор' . PHP_EOL;
        while (true) {
            $index = $this->number('Номер товара: ', 0, count($products));
            if ($index !== 0) {
                [$productName, $price] = $products[$index - 1];
                $count = $this->number('Количество: ', 0);
                if ($count > 0){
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



}