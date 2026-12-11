<?php

namespace App\Models;

/**
 * A registered user. Properties are private (encapsulation); read them through getters.
 */
class User
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email,
        private string $passwordHash,
        private string $createdAt = '',
    ) {
    }

    /** Build a User from a database row. */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password_hash'],
            (string) ($row['created_at'] ?? ''),
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getFirstName(): string
    {
        return explode(' ', trim($this->name))[0];
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    /** Compare a plain password with the stored bcrypt hash. */
    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->passwordHash);
    }
}
