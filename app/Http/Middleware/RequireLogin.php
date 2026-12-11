<?php

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Access control: only logged-in users may pass. */
class RequireLogin
{
    public function __construct(private AuthService $auth)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->auth->check()) {
            return redirect()->guest(route('login'))->with('error', 'Please log in to continue.');
        }

        return $next($request);
    }
}
