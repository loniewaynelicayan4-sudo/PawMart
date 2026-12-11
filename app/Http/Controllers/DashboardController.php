<?php

namespace App\Http\Controllers;

use App\Repositories\ItemRepository;
use App\Services\AuthService;

class DashboardController extends Controller
{
    public function __construct(
        private ItemRepository $items,
        private AuthService $auth,
    ) {
    }

    public function index()
    {
        $user  = $this->auth->user();
        $items = $this->items->allByUser($user->getId());

        $available = count(array_filter($items, fn ($item) => $item->isAvailable()));

        return view('dashboard.index', [
            'user'  => $user,
            'items' => $items,
            'stats' => [
                'total'     => count($items),
                'available' => $available,
                'sold'      => count($items) - $available,
            ],
        ]);
    }
}
