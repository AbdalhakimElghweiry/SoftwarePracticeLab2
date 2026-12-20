<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Task 9: turn the cart into an order (customers). */
    public function store(): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();
        $items = $customer->cart()->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        DB::transaction(function () use ($customer, $items) {
            $order = $customer->orders()->create([
                'total' => $items->sum(fn ($item) => $item->price * $item->pivot->qty),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'qty' => $item->pivot->qty,
                    'price' => $item->price,
                ]);
            }

            $customer->cart()->detach();
        });

        return redirect()->route('orders.mine')->with('success', 'Order placed.');
    }

    /** Task 10: the logged-in customer's own orders. */
    public function mine(): View
    {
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
        $orders = Order::with(['customer', 'items.menuItem'])->latest()->get();

        return view('orders.index', ['orders' => $orders]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled',
        ]);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Order updated.');
    }
}
