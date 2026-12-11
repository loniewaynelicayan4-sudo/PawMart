<?php

namespace App\Models;

/** One row of the shopping cart: an item and how many of it. */
class CartLine
{
    public function __construct(
        private Item $item,
        private int $quantity,
    ) {
    }

    public function getItem(): Item
    {
        return $this->item;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getSubtotal(): float
    {
        return $this->item->getPrice() * $this->quantity;
    }
}
