<?php

declare(strict_types=1);

namespace App;

final class Order
{
    /** @var list<array{price: int, quantity: int}> */
    private array $lines = [];

    public function add(int $price, int $quantity): void
    {
        $this->lines[] = ['price' => $price, 'quantity' => $quantity];
    }

    /** 割引後の合計金額（円）。1円未満は切り捨てる。 */
    public function total(int $discountPercent): int
    {
        $total = 0;
        foreach ($this->lines as $line) {
            $total += intdiv($line['price'] * $line['quantity'] * (100 - $discountPercent), 100);
        }

        return $total;
    }
}
