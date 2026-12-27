<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Customer;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * The logged-in customer's shopping cart.
 * The cart is the many-to-many link between customers and menu items
 * (table "cartsitems"), with the quantity stored on that link ("pivot").
 */
class CartController extends Controller
{
    /**
     * Show the cart page: cart lines, total price and the list of items that can be added.
     */
    public function index(): View
    {
        // Load the items in this customer's cart, plus each item's section in one go.
        $cartItems = $this->customer()->cart()->with('section')->get();

        // Send the data to the view. The total is price x quantity, added up over all lines.
        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $cartItems->sum(fn (MenuItem $item): int => $item->price * $item->pivot->qty),
            'menuItems' => MenuItem::with('section')->orderBy('name')->get(),
        ]);
    }

    /**
     * Add a menu item to the cart. The input is validated by AddToCartRequest.
     */
    public function store(AddToCartRequest $request): RedirectResponse
    {
        // Read the input as integers. The quantity is 1 if none was sent.
        $customer = $this->customer();
        $itemId = $request->integer('item_id');
        $qty = $request->integer('qty', 1);

        // Is this item already in the cart?
        $existing = $customer->cart()->whereKey($itemId)->first();
        // Yes: increase its quantity (never above 99). No: add a new cart line.
        if ($existing) {
            $customer->cart()->updateExistingPivot($itemId, [
                'qty' => min($existing->pivot->qty + $qty, 99),
            ]);
        } else {
            $customer->cart()->attach($itemId, ['qty' => $qty]);
        }

        // Go back to the cart with a one-time success message.
        return redirect()->route('cart.index')->with('success', 'Item added to your cart.');
    }

    /**
     * Change the quantity of an item that is already in the cart.
     */
    public function update(UpdateCartItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        // Returns the number of rows changed.
        $updated = $this->customer()->cart()->updateExistingPivot($menuItem->id, [
            'qty' => $request->integer('qty'),
        ]);
        // Nothing changed means the item is not in this cart: show a 404 page.
        abort_if($updated === 0, 404);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    /**
     * Remove an item from the cart. The menu item itself is not deleted.
     */
    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        // detach() deletes only the link row between the customer and the item.
        $this->customer()->cart()->detach($menuItem->id);

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    /**
     * Helper: the customer logged in through the "customer" guard.
     * The routes use auth:customer, so there is always one here.
     */
    private function customer(): Customer
    {
        return Auth::guard('customer')->user();
    }
}
