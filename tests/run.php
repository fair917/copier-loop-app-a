<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Order;

$order = new Order();
$order->add(1000, 2);
$order->add(500, 1);

$fractionOrder = new Order();
$fractionOrder->add(105, 1);
$fractionOrder->add(105, 1);
$fractionOrder->add(105, 1);

/** @var list<array{string, int, int}> $cases 名前、期待する値、実際の値 */
$cases = [
    ['割引なし', 2500, $order->total(0)],
    ['10%引き', 2250, $order->total(10)],
    ['端数は合計してから切り捨てる', 283, $fractionOrder->total(10)],
];

$failed = 0;
foreach ($cases as [$name, $expected, $actual]) {
    $ok = $expected === $actual;
    $failed += $ok ? 0 : 1;
    printf("%s %s（期待 %d / 実際 %d）\n", $ok ? 'OK' : 'NG', $name, $expected, $actual);
}

exit($failed === 0 ? 0 : 1);
