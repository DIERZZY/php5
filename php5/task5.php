<?php
$orders = [
    ['id' => 1, 'customer' => 'Иван', 'total' => 1200, 'status' => 'done'],
    ['id' => 2, 'customer' => 'Мария', 'total' => 800, 'status' => 'new'],
    ['id' => 3, 'customer' => 'Пётр', 'total' => 3500, 'status' => 'done'],
    ['id' => 4, 'customer' => 'Анна', 'total' => 600, 'status' => 'cancelled'],
    ['id' => 5, 'customer' => 'Олег', 'total' => 2100, 'status' => 'done'],
];

//выручка по выполненным заказам
$doneOrders = array_filter($orders, fn($o) => $o['status'] === 'done');
$revenue = array_reduce($doneOrders, fn($sum, $o) => $sum + $o['total'], 0);
echo "Выручка по выполненным заказам: " . $revenue . " руб.\n";

//заказы на сумму свыше 1000 руб.
$bigOrders = array_filter($orders, fn($o) => $o['total'] > 1000);
echo "\nЗаказы свыше 1000 руб.:\n";
foreach ($bigOrders as $o) {
    echo 'Заказ №' . $o['id'] . ' - ' . $o['total'] . ' руб. (' . $o['customer'] . ")\n";
}

//самый дорогой выполненный заказ
$doneOrdersCopy = $doneOrders;
usort($doneOrdersCopy, fn($a, $b) => $b['total'] <=> $a['total']);
$mostExpensive = $doneOrdersCopy[0];
echo "\nСамый дорогой выполненный заказ: №" . $mostExpensive['id'] . 
     ' - ' . $mostExpensive['total'] . " руб.\n";

//имена всех клиентов без дубликатов
$names = array_map(fn($o) => $o['customer'], $orders);
$uniqueNames = array_unique($names);
echo "\nКлиенты:\n";
foreach ($uniqueNames as $name) {
    echo $name . "\n";
}

//итоговая статистика
$totalOrders = count($orders);
$doneCount = count($doneOrders);
$cancelledCount = count(array_filter($orders, fn($o) => $o['status'] === 'cancelled'));

echo "\nИтоговая статистика:\n";
echo "Всего заказов: " . $totalOrders . "\n";
echo "Выполнено: " . $doneCount . "\n";
echo "Отменено: " . $cancelledCount . "\n";
echo "Сумма выручки: " . $revenue . " руб.\n";