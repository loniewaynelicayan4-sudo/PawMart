<?php

namespace App\Repositories;

use App\Models\Item;

/**
 * All SQL for the `items` table: the CRUD operations plus marketplace search.
 *
 *  Create -> create()      INSERT
 *  Read   -> findById(), searchPublic(), allByUser() ...   SELECT
 *  Update -> update()      UPDATE  (restricted to the owner)
 *  Delete -> delete()      DELETE  (restricted to the owner)
 */
class ItemRepository extends BaseRepository
{
    private const SELECT = 'SELECT i.*, c.name AS category_name, c.slug AS category_slug, u.name AS seller_name
                            FROM items i
                            JOIN categories c ON c.id = i.category_id
                            JOIN users u ON u.id = i.user_id';

    private const PUBLIC_ONLY = "i.status = 'available' AND i.stock > 0";

    // ---------------------------------------------------------------- READ

    public function findById(int $id): ?Item
    {
        $row = $this->run(self::SELECT.' WHERE i.id = ? LIMIT 1', [$id])->fetch();

        return $row ? Item::fromRow($row) : null;
    }

    /** Fetch an item only if it belongs to the given user (used for edit / update / delete). */
    public function findByIdForUser(int $id, int $userId): ?Item
    {
        $row = $this->run(self::SELECT.' WHERE i.id = ? AND i.user_id = ? LIMIT 1', [$id, $userId])->fetch();

        return $row ? Item::fromRow($row) : null;
    }

    /** @param int[] $ids @return Item[] */
    public function findManyByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->run(self::SELECT." WHERE i.id IN ($placeholders)", array_map('intval', $ids))->fetchAll();

        return array_map(fn (array $r) => Item::fromRow($r), $rows);
    }

    /** Items shown on the public marketplace (available + in stock), newest first. @return Item[] */
    public function searchPublic(?int $categoryId, ?string $query, int $limit, int $offset): array
    {
        [$where, $params] = $this->publicFilter($categoryId, $query);
        $params[] = $limit;
        $params[] = $offset;

        $rows = $this->run(
            self::SELECT.' WHERE '.$where.' ORDER BY i.created_at DESC, i.id DESC LIMIT ? OFFSET ?',
            $params
        )->fetchAll();

        return array_map(fn (array $r) => Item::fromRow($r), $rows);
    }

    public function countPublic(?int $categoryId, ?string $query): int
    {
        [$where, $params] = $this->publicFilter($categoryId, $query);

        return (int) $this->run('SELECT COUNT(*) FROM items i WHERE '.$where, $params)->fetchColumn();
    }

    /** Other available items from the same category (for the product page). @return Item[] */
    public function relatedTo(Item $item, int $limit = 4): array
    {
        $rows = $this->run(
            self::SELECT.' WHERE '.self::PUBLIC_ONLY.' AND i.category_id = ? AND i.id <> ? ORDER BY i.id DESC LIMIT ?',
            [$item->getCategoryId(), $item->getId(), $limit]
        )->fetchAll();

        return array_map(fn (array $r) => Item::fromRow($r), $rows);
    }

    /** Everything a user has posted (any status) for the dashboard table. @return Item[] */
    public function allByUser(int $userId): array
    {
        $rows = $this->run(self::SELECT.' WHERE i.user_id = ? ORDER BY i.id DESC', [$userId])->fetchAll();

        return array_map(fn (array $r) => Item::fromRow($r), $rows);
    }

    // -------------------------------------------------------------- CREATE

    /** @param array{user_id:int,category_id:int,name:string,description:string,price:float,stock:int,image:?string,status:string} $d */
    public function create(array $d): int
    {
        $this->run(
            'INSERT INTO items (user_id, category_id, name, description, price, stock, image, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['user_id'], $d['category_id'], $d['name'], $d['description'],
                number_format($d['price'], 2, '.', ''), $d['stock'], $d['image'], $d['status'],
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    // -------------------------------------------------------------- UPDATE

    /** Only updates the row if it belongs to $userId. @param array<string,mixed> $d */
    public function update(int $id, int $userId, array $d): void
    {
        $this->run(
            'UPDATE items
                SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, image = ?, status = ?
              WHERE id = ? AND user_id = ?',
            [
                $d['category_id'], $d['name'], $d['description'],
                number_format($d['price'], 2, '.', ''), $d['stock'], $d['image'], $d['status'],
                $id, $userId,
            ]
        );
    }

    /**
     * Take $qty units out of stock (used by checkout). The WHERE clause makes it atomic:
     * it fails (returns false) if someone else bought the last units first.
     * Status is assigned BEFORE stock so both use the original stock value.
     */
    public function decrementStock(int $id, int $qty): bool
    {
        $stmt = $this->run(
            "UPDATE items
                SET status = CASE WHEN stock - ? <= 0 THEN 'sold' ELSE status END,
                    stock  = stock - ?
              WHERE id = ? AND status = 'available' AND stock >= ?",
            [$qty, $qty, $id, $qty]
        );

        return $stmt->rowCount() === 1;
    }

    // -------------------------------------------------------------- DELETE

    /** Only deletes the row if it belongs to $userId. Returns true when a row was removed. */
    public function delete(int $id, int $userId): bool
    {
        return $this->run('DELETE FROM items WHERE id = ? AND user_id = ?', [$id, $userId])->rowCount() === 1;
    }

    // ------------------------------------------------------------- HELPERS

    /** @return array{0:string, 1:array<int,mixed>} */
    private function publicFilter(?int $categoryId, ?string $query): array
    {
        $where  = self::PUBLIC_ONLY;
        $params = [];

        if ($categoryId) {
            $where   .= ' AND i.category_id = ?';
            $params[] = $categoryId;
        }

        if ($query !== null && $query !== '') {
            // "!" is the escape character so a user typing % or _ is matched literally.
            $like     = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $query).'%';
            $where   .= " AND (i.name LIKE ? ESCAPE '!' OR i.description LIKE ? ESCAPE '!')";
            $params[] = $like;
            $params[] = $like;
        }

        return [$where, $params];
    }
}
