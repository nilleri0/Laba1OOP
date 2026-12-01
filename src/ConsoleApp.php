<?php

namespace src;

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

    public function run(): void
    {
        while (true) {
            echo PHP_EOL . 'Служба доставки' . PHP_EOL;
            $action = $this->choose(self::MENU);
            if ($action === 5) {
                break;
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

}