<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(): View
    {
        $menuItems = MenuItem::with('section')->get();

        return view('menuitems.index', ['menuItems' => $menuItems]);
    }

    public function create(): View
    {
        return view('menuitems.create', ['sections' => Section::orderBy('name')->get()]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        MenuItem::create($request->validated());

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function show(MenuItem $menuItem): View
    {
        return view('menuitems.show', ['menuItem' => $menuItem]);
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('menuitems.edit', [
            'menuItem' => $menuItem,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem)
    {
        $menuItem->update($request->validated());

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        // Old orders keep a foreign key to the item, so deleting it would crash.
        if ($menuItem->orderItems()->exists()) {
            return redirect()->route('menuitems.index')
                ->with('error', 'This item is part of past orders and cannot be deleted.');
        }

        $menuItem->delete();

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
