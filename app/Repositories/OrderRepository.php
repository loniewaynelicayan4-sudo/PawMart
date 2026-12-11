<?php

namespace App\Repositories;

class OrderRepository extends BaseRepository
{
    public function create(int $userId, float $total): int
    {
        $this->run('INSERT INTO orders (user_id, total) VALUES (?, ?)', [$userId, number_format($total, 2, '.', '')]);

        return (int) $this->db->lastInsertId();
    }

    /** Store a snapshot of the item (name + price) so history survives later edits or deletion. */
    public function addLine(int $orderId, int $itemId, string $name, float $unitPrice, int $quantity): void
    {
        $this->run(
            'INSERT INTO order_items (order_id, item_id, item_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)',
            [$orderId, $itemId, $name, number_format($unitPrice, 2, '.', ''), $quantity]
        );
    }

    /**
     * Orders of one buyer, newest first, each with its lines.
     *
     * @return array<int, array{id:int, total:float, created_at:string, lines:array<int, array<string,mixed>>}>
     */
    public function forUser(int $userId): array
    {
        $orders = $this->run('SELECT id, total, created_at FROM orders WHERE user_id = ? ORDER BY id DESC', [$userId])->fetchAll();

        foreach ($orders as &$order) {
            $order['id']    = (int) $order['id'];
            $order['total'] = (float) $order['total'];
            $order['lines'] = $this->run(
                'SELECT item_name, unit_price, quantity FROM order_items WHERE order_id = ? ORDER BY id ASC',
                [$order['id']]
            )->fetchAll();
        }
        unset($order);

        return $orders;
    }
}
