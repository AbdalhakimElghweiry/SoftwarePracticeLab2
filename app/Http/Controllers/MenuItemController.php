<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\View\View;

/**
 * Manage menu items. Anyone can list and view them; creating, editing and
 * deleting require an employee login (see routes/web.php).
 */
class MenuItemController extends Controller
{
    /**
     * List all menu items.
     */
    public function index(): View
    {
        // with('section') loads the sections up front, avoiding one query per item.
        $menuItems = MenuItem::with('section')->get();

        return view('menuitems.index', ['menuItems' => $menuItems]);
    }

    /**
     * Show the "add menu item" form, with the sections for its dropdown.
     */
    public function create(): View
    {
        return view('menuitems.create', ['sections' => Section::orderBy('name')->get()]);
    }

    /**
     * Save a new menu item. The input is validated by StoreMenuItemRequest.
     */
    public function store(StoreMenuItemRequest $request)
    {
        // Insert the record using only the validated fields.
        MenuItem::create($request->validated());

        // Back to the list with a success message.
        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item created successfully.');
    }

    /**
     * Show one menu item. Laravel finds it from the ID in the URL (route model binding).
     */
    public function show(MenuItem $menuItem): View
    {
        return view('menuitems.show', ['menuItem' => $menuItem]);
    }

    /**
     * Show the edit form, with the current values and the section dropdown.
     */
    public function edit(MenuItem $menuItem): View
    {
        return view('menuitems.edit', [
            'menuItem' => $menuItem,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    /**
     * Save changes to a menu item. The input is validated by UpdateMenuItemRequest.
     */
    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem)
    {
        // Update the record using only the validated fields.
        $menuItem->update($request->validated());

        // Back to the list with a success message.
        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Delete a menu item, unless it appears in a past order.
     */
    public function destroy(MenuItem $menuItem)
    {
        // Old orders keep a foreign key to the item, so deleting it would crash.
        if ($menuItem->orderItems()->exists()) {
            return redirect()->route('menuitems.index')
                ->with('error', 'This item is part of past orders and cannot be deleted.');
        }

        // Safe to delete.
        $menuItem->delete();

        // Back to the list with a success message.
        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
