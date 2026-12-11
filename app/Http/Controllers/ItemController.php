<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Services\AuthService;
use App\Services\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD for the logged-in user's own items.
 * Every query is scoped to the current user's id, so nobody can touch someone else's listing.
 */
class ItemController extends Controller
{
    public function __construct(
        private ItemRepository $items,
        private CategoryRepository $categories,
        private AuthService $auth,
        private ImageUploader $uploader,
    ) {
    }

    // ------------------------------------------------------------- CREATE

    public function create()
    {
        return view('items.form', ['item' => null, 'categories' => $this->categories->all()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $this->auth->user()->getId();
        $data['image']   = $request->hasFile('image') ? $this->uploader->store($request->file('image')) : null;

        $id = $this->items->create($data);

        return redirect()->route('dashboard')->with('success', "“{$data['name']}” was posted (item #{$id}).");
    }

    // --------------------------------------------------------------- READ

    public function edit(int $id)
    {
        return view('items.form', [
            'item'       => $this->ownedItem($id),
            'categories' => $this->categories->all(),
        ]);
    }

    // ------------------------------------------------------------- UPDATE

    public function update(Request $request, int $id)
    {
        $item = $this->ownedItem($id);
        $data = $this->validated($request);

        $data['image'] = $item->getImage();

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->store($request->file('image'));
            $this->uploader->delete($item->getImage());
        } elseif ($request->boolean('remove_image')) {
            $this->uploader->delete($item->getImage());
            $data['image'] = null;
        }

        $this->items->update($item->getId(), $this->auth->user()->getId(), $data);

        return redirect()->route('dashboard')->with('success', "“{$data['name']}” was updated.");
    }

    // ------------------------------------------------------------- DELETE

    public function destroy(int $id)
    {
        $item = $this->ownedItem($id);

        if ($this->items->delete($item->getId(), $this->auth->user()->getId())) {
            $this->uploader->delete($item->getImage());
        }

        return redirect()->route('dashboard')->with('success', "“{$item->getName()}” was removed.");
    }

    // ------------------------------------------------------------ HELPERS

    /** Load an item only if it belongs to the logged-in user, otherwise 404. */
    private function ownedItem(int $id): Item
    {
        return $this->items->findByIdForUser($id, $this->auth->user()->getId()) ?? abort(404);
    }

    /** Server-side validation shared by store() and update(). */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:120'],
            'category_id' => ['required', 'integer', Rule::in($this->categories->ids())],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'price'       => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'stock'       => ['required', 'integer', 'min:0', 'max:100000'],
            'status'      => ['required', Rule::in([Item::STATUS_AVAILABLE, Item::STATUS_SOLD])],
            'image'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $stock = (int) $data['stock'];

        return [
            'name'        => trim($data['name']),
            'category_id' => (int) $data['category_id'],
            'description' => trim($data['description']),
            'price'       => round((float) $data['price'], 2),
            'stock'       => $stock,
            // Nothing left to sell means the listing is sold out.
            'status'      => $stock === 0 ? Item::STATUS_SOLD : $data['status'],
        ];
    }
}
