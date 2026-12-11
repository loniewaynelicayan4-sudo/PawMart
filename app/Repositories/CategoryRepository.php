<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository extends BaseRepository
{
    /** @return Category[] */
    public function all(): array
    {
        $rows = $this->run('SELECT * FROM categories ORDER BY id ASC')->fetchAll();

        return array_map(fn (array $r) => Category::fromRow($r), $rows);
    }

    /** @return int[] */
    public function ids(): array
    {
        return array_map('intval', $this->run('SELECT id FROM categories')->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function create(string $name, string $slug): int
    {
        $this->run('INSERT INTO categories (name, slug) VALUES (?, ?)', [$name, $slug]);

        return (int) $this->db->lastInsertId();
    }

    public function count(): int
    {
        return (int) $this->run('SELECT COUNT(*) FROM categories')->fetchColumn();
    }
}
