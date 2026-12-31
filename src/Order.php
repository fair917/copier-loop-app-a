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

    /** 割引後の合計金額（円）。明細ごとではなく、合計に割引をかけてから1円未満を切り捨てる。 */
    public function total(int $discountPercent): int
    {
        $subtotal = 0;
        foreach ($this->lines as $line) {
            $subtotal += $line['price'] * $line['quantity'];
        }

        return intdiv($subtotal * (100 - $discountPercent), 100);
    }
}
