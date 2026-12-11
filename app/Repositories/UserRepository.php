<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function findById(int $id): ?User
    {
        $row = $this->run('SELECT * FROM users WHERE id = ? LIMIT 1', [$id])->fetch();

        return $row ? User::fromRow($row) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $row = $this->run('SELECT * FROM users WHERE email = ? LIMIT 1', [$email])->fetch();

        return $row ? User::fromRow($row) : null;
    }

    public function emailExists(string $email): bool
    {
        return (bool) $this->run('SELECT 1 FROM users WHERE email = ? LIMIT 1', [$email])->fetchColumn();
    }

    /** INSERT. Receives an already-hashed password. Returns the new id. */
    public function create(string $name, string $email, string $passwordHash): int
    {
        $this->run(
            'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)',
            [$name, $email, $passwordHash]
        );

        return (int) $this->db->lastInsertId();
    }

    public function count(): int
    {
        return (int) $this->run('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
