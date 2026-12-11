<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Repositories\ItemRepository;
use App\Services\AuthService;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cart,
        private ItemRepository $items,
        private AuthService $auth,
        private CheckoutService $checkout,
    ) {
    }

    public function index()
    {
        $lines = $this->cart->lines();

        return view('cart.index', [
            'lines'    => $lines,
            'total'    => $this->cart->total($lines),
            'loggedIn' => $this->auth->check(),
        ]);
    }

    public function add(Request $request, int $id)
    {
        $qty  = max(1, $request->integer('quantity', 1));
        $item = $this->items->findById($id) ?? abort(404);
        $user = $this->auth->user();

        if (!$item->isAvailable()) {
            return back()->with('error', "Sorry, {$item->getName()} is sold out.");
        }

        if ($user !== null && $item->isOwnedBy($user->getId())) {
            return back()->with('error', "That's your own listing - you can't add it to your cart.");
        }

        $wanted = min($this->cart->quantityOf($id) + $qty, $item->getStock());
        $this->cart->setQuantity($id, $wanted);

        return back()->with('success', "Added {$item->getName()} to your cart.");
    }

    public function update(Request $request, int $id)
    {
        $item = $this->items->findById($id);
        $qty  = $request->integer('quantity');

        if ($item !== null) {
            $qty = min($qty, $item->getStock());
        }

        $this->cart->setQuantity($id, $qty);

        return redirect()->route('cart.index');
    }

    public function remove(int $id)
    {
        $this->cart->remove($id);

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    public function checkout()
    {
        $user = $this->auth->user();

        try {
            $this->checkout->placeOrder($user->getId(), $this->cart->lines());
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $this->cart->clear();

        return redirect()->route('orders.index')->with('success', 'Order placed! The sellers have been notified. 🐶');
    }
}
