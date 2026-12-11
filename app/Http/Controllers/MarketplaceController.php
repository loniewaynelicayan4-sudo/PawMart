<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Services\AuthService;
use App\Services\CartService;
use Illuminate\Http\Request;

/** The public side: browse, search and view products. */
class MarketplaceController extends Controller
{
    private const PER_PAGE = 12;

    public function __construct(
        private ItemRepository $items,
        private CategoryRepository $categories,
        private AuthService $auth,
        private CartService $cart,
    ) {
    }

    public function index(Request $request)
    {
        $q          = trim((string) $request->query('q', ''));
        $categoryId = $request->integer('category') ?: null;
        $page       = max(1, $request->integer('page', 1));

        $total = $this->items->countPublic($categoryId, $q);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page  = min($page, $pages);

        return view('marketplace.index', [
            'items'      => $this->items->searchPublic($categoryId, $q, self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'categories' => $this->categories->all(),
            'q'          => $q,
            'categoryId' => $categoryId,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
        ]);
    }

    public function show(int $id)
    {
        $item = $this->items->findById($id) ?? abort(404);
        $user = $this->auth->user();

        return view('marketplace.show', [
            'item'      => $item,
            'related'   => $this->items->relatedTo($item),
            'isOwner'   => $user !== null && $item->isOwnedBy($user->getId()),
            'inCartQty' => $this->cart->quantityOf($item->getId()),
        ]);
    }
}
