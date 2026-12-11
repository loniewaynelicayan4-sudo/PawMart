<?php

namespace App\Services;

use App\Exceptions\CheckoutException;
use App\Models\CartLine;
use App\Repositories\ItemRepository;
use App\Repositories\OrderRepository;
use PDO;
use Throwable;

/**
 * Turns a cart into an order inside ONE database transaction:
 * either every step succeeds (commit) or nothing is saved (rollback).
 */
class CheckoutService
{
    public function __construct(
        private PDO $pdo,
        private ItemRepository $items,
        private OrderRepository $orders,
    ) {
    }

    /**
     * @param CartLine[] $lines
     * @return int the new order id
     * @throws CheckoutException when an item can't be bought
     */
    public function placeOrder(int $buyerId, array $lines): int
    {
        if ($lines === []) {
            throw new CheckoutException('Your cart is empty.');
        }

        $this->pdo->beginTransaction();

        try {
            $total = 0.0;

            foreach ($lines as $line) {
                $item = $line->getItem();

                if ($item->isOwnedBy($buyerId)) {
                    throw new CheckoutException("You can't buy your own item ({$item->getName()}). Remove it from the cart.");
                }

                if (!$this->items->decrementStock($item->getId(), $line->getQuantity())) {
                    throw new CheckoutException("Sorry, {$item->getName()} doesn't have enough stock any more.");
                }

                $total += $line->getSubtotal();
            }

            $orderId = $this->orders->create($buyerId, $total);

            foreach ($lines as $line) {
                $item = $line->getItem();
                $this->orders->addLine($orderId, $item->getId(), $item->getName(), $item->getPrice(), $line->getQuantity());
            }

            $this->pdo->commit();

            return $orderId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
