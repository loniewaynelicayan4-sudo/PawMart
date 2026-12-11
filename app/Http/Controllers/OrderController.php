<?php

namespace App\Http\Controllers;

use App\Repositories\OrderRepository;
use App\Services\AuthService;

class OrderController extends Controller
{
    public function __construct(
        private OrderRepository $orders,
        private AuthService $auth,
    ) {
    }

    public function index()
    {
        return view('orders.index', [
            'orders' => $this->orders->forUser($this->auth->user()->getId()),
        ]);
    }
}
