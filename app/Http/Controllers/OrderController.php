<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Orders: customers place and view them, employees see them all and
 * change their status.
 */
class OrderController extends Controller
{
    /** Task 9: turn the cart into an order (customers). */
    public function store(): RedirectResponse
    {
        // The logged-in customer and everything currently in their cart.
        $customer = Auth::guard('customer')->user();
        $items = $customer->cart()->get();

        // An empty cart cannot be ordered: go back with an error.
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        // A transaction makes all the steps below succeed together or not at all.
        DB::transaction(function () use ($customer, $items) {
            // 1. Create the order with its total (price x quantity of every line).
            $order = $customer->orders()->create([
                'total' => $items->sum(fn ($item) => $item->price * $item->pivot->qty),
            ]);

            // 2. Copy each cart line into the order. The price is copied too, so later
            //    menu price changes do not alter old orders.
            foreach ($items as $item) {
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'qty' => $item->pivot->qty,
                    'price' => $item->price,
                ]);
            }

            // 3. Empty the cart.
            $customer->cart()->detach();
        });

        // Show the customer their orders.
        return redirect()->route('orders.mine')->with('success', 'Order placed.');
    }

    /** Task 10: the logged-in customer's own orders. */
    public function mine(): View
    {
        // Newest first, with the order lines and their menu items loaded up front.
        $orders = Auth::guard('customer')->user()
            ->orders()
            ->with('items.menuItem')
            ->latest()
            ->get();

        return view('orders.mine', ['orders' => $orders]);
    }

    /** Task 11: every order, for employees. */
    public function index(): View
    {
        // Newest first, with the customer and order lines loaded up front.
        $orders = Order::with(['customer', 'items.menuItem'])->latest()->get();

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Change the status of an order (employees).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        // Only these four statuses are accepted.
        $data = $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled',
        ]);

        // Save the new status.
        $order->update($data);

        // Back to the order list with a success message.
        return redirect()->route('orders.index')->with('success', 'Order updated.');
    }
}
