<?php

declare(strict_types=1);

$orders = [
    ['id' => 1, 'customer' => 'Иван', 'total' => 1200, 'status' => 'done'],
    ['id' => 2, 'customer' => 'Мария', 'total' => 800, 'status' => 'new'],
    ['id' => 3, 'customer' => 'Пётр', 'total' => 3500, 'status' => 'done'],
    ['id' => 4, 'customer' => 'Анна', 'total' => 600, 'status' => 'cancelled'],
    ['id' => 5, 'customer' => 'Олег', 'total' => 2100, 'status' => 'done'],
];

$doneOrders = array_filter(
    $orders,
    fn(array $order): bool => $order['status'] === 'done'
);

// 1. выручка по выполненным заказам
$revenue = array_reduce(
    $doneOrders,
    fn(int|float $sum, array $order): int|float => $sum + $order['total'],
    0
);

// 2. заказы на сумму свыше 1000 руб. в виде строк «Заказ №3 – 3500 руб. (Пётр)»
$bigOrders = array_filter(
    $orders,
    fn(array $order): bool => $order['total'] > 1000
);
$bigOrderLines = array_map(
    fn(array $order): string => "Заказ №{$order['id']} {$order['total']} руб. ({$order['customer']})",
    $bigOrders
);

// 3. самый дорогой выполненный заказ
$doneSortedDesc = $doneOrders;
usort(
    $doneSortedDesc,
    fn(array $a, array $b): int => $b['total'] <=> $a['total']
);
$topDoneOrder = array_values($doneSortedDesc)[0] ?? null;

// 4. массив имён всех клиентов без дубликатов
$uniqueCustomers = array_values(array_unique(array_map(
    fn(array $order): string => $order['customer'],
    $orders
)));

// 5. итоговая статистика
$totalCount = count($orders);
$doneCount = count($doneOrders);
$cancelledCount = count(array_filter(
    $orders,
    fn(array $order): bool => $order['status'] === 'cancelled'
));

echo "ОТЧЁТ ПО ЗАКАЗАМ" . PHP_EOL;
echo "Выручка по выполненным заказам: {$revenue} руб." . PHP_EOL . PHP_EOL;

echo "Заказы свыше 1000 руб.:" . PHP_EOL;
foreach ($bigOrderLines as $line) {
    echo "- {$line}" . PHP_EOL;
}
echo PHP_EOL;

if ($topDoneOrder !== null) {
    echo "Самый дорогой выполненный заказ: Заказ №{$topDoneOrder['id']} — {$topDoneOrder['total']} руб. ({$topDoneOrder['customer']})" . PHP_EOL . PHP_EOL;
}

echo "Клиенты (без дубликатов): " . implode(', ', $uniqueCustomers) . PHP_EOL . PHP_EOL;

echo "Итоговая статистика:" . PHP_EOL;
echo "- Всего заказов: {$totalCount}" . PHP_EOL;
echo "- Выполнено: {$doneCount}" . PHP_EOL;
echo "- Отменено: {$cancelledCount}" . PHP_EOL;
echo "- Сумма выручки: {$revenue} руб." . PHP_EOL;