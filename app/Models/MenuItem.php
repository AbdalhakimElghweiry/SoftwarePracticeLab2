<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A dish or drink on the menu (table "menu_items").
 */
class MenuItem extends Model
{
    // Columns that may be mass assigned with create() and update().
    protected $fillable = ['name', 'price', 'section_id'];

    /**
     * Each item belongs to one section.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * The customers who have this item in their cart (the reverse of Customer::cart).
     */
    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'cartsitems', 'item_id', 'customer_id')
            ->withPivot('qty')
            ->withTimestamps();
    }

    /**
     * The order lines that refer to this item. Used to block deleting ordered items.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
