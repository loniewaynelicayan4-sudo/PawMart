<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;

/**
 * Session-based authentication.
 * Passwords are hashed with password_hash() (bcrypt) and checked with password_verify().
 * Only the user's id is kept in the session, never the password.
 */
class AuthService
{
    private const SESSION_KEY = 'user_id';

    private ?User $cached = null;

    public function __construct(private UserRepository $users)
    {
    }

    public function register(string $name, string $email, string $plainPassword): User
    {
        $id = $this->users->create($name, $email, password_hash($plainPassword, PASSWORD_DEFAULT));

        return $this->users->findById($id);
    }

    /** Returns the user when the credentials are right, otherwise null. */
    public function attempt(string $email, string $plainPassword): ?User
    {
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            // Burn the same time as a real check so response time doesn't reveal which emails exist.
            password_verify($plainPassword, '$2y$10$uR1K5nPPV7shef/IHX2MSO3yK1CRmXnW8bB0Ex.HrZzsbU8mgWKaW');

            return null;
        }

        return $user->verifyPassword($plainPassword) ? $user : null;
    }

    public function login(User $user): void
    {
        session()->regenerate();                 // new session id => prevents session fixation
        session()->put(self::SESSION_KEY, $user->getId());
        $this->cached = $user;
    }

    public function logout(): void
    {
        session()->forget(self::SESSION_KEY);
        session()->invalidate();
        session()->regenerateToken();
        $this->cached = null;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function user(): ?User
    {
        if ($this->cached === null && session()->has(self::SESSION_KEY)) {
            $this->cached = $this->users->findById((int) session()->get(self::SESSION_KEY));

            if ($this->cached === null) {           // account no longer exists
                session()->forget(self::SESSION_KEY);
            }
        }

        return $this->cached;
    }
}
