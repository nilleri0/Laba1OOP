<?php

namespace src\Order;

use src\Delivery\DeliveryMethod;

class OrderService

{
    public array $orders = [];

    public function created(Client $client, array $items): array
    {
        if ($client->name === '') {
            return [null, "Введите имя клиента"];
        }
        if (count($items) === 0) {
            return [null, 'Добавьте хотя бы один товар'];
        }
        $order = new Order(count($this->orders) + 1, $client);
        foreach ($items as $item) {
            $error = $order->addItem($item);
            if ($error !== null) {
                return [null, $error];
            }
        }
        $this->orders[] = $order;
        return [null, $order];
    }

}