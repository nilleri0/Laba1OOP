<?php

namespace src\Order;

use src\Delivery\DeliveryMethod;

class Order
{
    public int $number;
    public Client $client;
    public string $adress = '';
    private array $items = [];
    private ?DeliveryMethod $method = null;
    private ?Courier $courier = null;
    private string $status = 'Новый';

    public function __construct(int $number, Client $client)
    {
        $this->number = $number;
        $this->client = $client;
    }

    public function addItem(Item $item): ?string
    {
        if ($this->status !== 'Новый') {
            return 'Добавлять заказы можно только в новый заказ';
        }
        if ($item->name === '' || $item->price <= 0 || $item->count <= 0) {
            return 'Проверьте название, цену и количество товаров';
        }
        $this->items[] = $item;
        return null;
    }

    public function setDelivery(DeliveryMethod $method, string $adress = ''): ?string
    {
        if ($this->status !== 'Новый') {
            return 'Выбрать доставку можно только для нового заказа';
        }
        if ($method->needsCourier && trim($adress) === '') {
            return 'Введите адрес доставки';
        }
        $this->method = $method;
        $this->adress = $method->needsCourier ? trim($adress) : '';
        $this->courier = null;
        return null;

    }

    public function totalItems(): int
    {
        $amount = 0;
        foreach ($this->items as $item) {
            $amount += $item->cost();
        }
        if ($this->method !== null) {
            $amount += $this->method->deliveryPrice();
        }
        return $amount;

    }

    public function details(): string
    {
        $lines = ["Заказ номер {$this->number} | {$this->client->name} | {$this->status}"];

        foreach ($this->items as $item) {
            $lines[] = "{$item->name} | {$item->count} * {$item->price} = {$item->cost()} руб.";
        }
        if ($this->method !== null) {
            $lines[] = "{$this->method->name} : {$this->method->deliveryPrice()} руб. ";
            if ($this->method->getDeliveryTime() !== '') {
                $lines[] = 'Срок: ' . $this->method->getDeliveryTime();
            }
        }

        if ($this->adress !== '') {
            $lines[] = 'Адрес: ' . $this->adress;
        }

        if ($this->courier !== null) {
            $lines[] = 'Курьер: ' . $this->courier->name;
        }
        $lines[] = 'Итого: ' . $this->totalItems() . ' руб.';
        return implode(PHP_EOL, $lines);
    }
}