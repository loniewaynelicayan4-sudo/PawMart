<?php

namespace App\Services;

use App\Models\CartLine;
use App\Repositories\ItemRepository;

/** Shopping cart stored in the session as [itemId => quantity]. */
class CartService
{
    private const SESSION_KEY = 'cart';

    public function __construct(private ItemRepository $items)
    {
    }

    /** @return array<int,int> */
    private function raw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function add(int $itemId, int $qty = 1): void
    {
        $cart = $this->raw();
        $cart[$itemId] = ($cart[$itemId] ?? 0) + max(1, $qty);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function setQuantity(int $itemId, int $qty): void
    {
        $cart = $this->raw();

        if ($qty <= 0) {
            unset($cart[$itemId]);
        } else {
            $cart[$itemId] = $qty;
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $itemId): void
    {
        $this->setQuantity($itemId, 0);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function quantityOf(int $itemId): int
    {
        return $this->raw()[$itemId] ?? 0;
    }

    /** Number of units in the cart (for the badge in the header). */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * Cart rows built from FRESH database data (prices and stock may have changed).
     * Items that vanished or sold out are dropped; quantities are capped to the stock.
     *
     * @return CartLine[]
     */
    public function lines(): array
    {
        $raw = $this->raw();
        $lines = [];
        $clean = [];

        foreach ($this->items->findManyByIds(array_keys($raw)) as $item) {
            if (!$item->isAvailable()) {
                continue;
            }

            $qty = min($raw[$item->getId()], $item->getStock());
            $clean[$item->getId()] = $qty;
            $lines[] = new CartLine($item, $qty);
        }

        session()->put(self::SESSION_KEY, $clean);

        return $lines;
    }

    /** @param CartLine[] $lines */
    public function total(array $lines): float
    {
        return array_sum(array_map(fn (CartLine $l) => $l->getSubtotal(), $lines));
    }
}
