<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepository;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use PDOException;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function __construct(
        private AuthService $auth,
        private UserRepository $users,
    ) {
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'email:rfc', 'max:150'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $email = Str::lower($data['email']);

        if ($this->users->emailExists($email)) {
            throw ValidationException::withMessages(['email' => 'That email is already registered. Try logging in.']);
        }

        try {
            $user = $this->auth->register(trim($data['name']), $email, $data['password']);
        } catch (PDOException $e) {
            // 23000 = duplicate key: someone registered the same email a split-second earlier.
            if ($e->getCode() === '23000') {
                throw ValidationException::withMessages(['email' => 'That email is already registered. Try logging in.']);
            }
            throw $e;
        }

        $this->auth->login($user);

        return redirect()->route('dashboard')->with('success', "Welcome to PawMart, {$user->getFirstName()}! 🐾");
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower($data['email']);
        $key   = 'login:'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages(['email' => "Too many login attempts. Try again in {$seconds} seconds."]);
        }

        $user = $this->auth->attempt($email, $data['password']);

        if ($user === null) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'Those credentials do not match our records.']);
        }

        RateLimiter::clear($key);
        $this->auth->login($user);

        return redirect()->intended(route('dashboard'))->with('success', "Welcome back, {$user->getFirstName()}!");
    }

    public function logout()
    {
        $this->auth->logout();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
