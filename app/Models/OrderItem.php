<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of an order (table "order_items"): item, quantity and the price
 * at the time of ordering.
 */
class OrderItem extends Model
{
    // Columns that may be mass assigned with create() and update().
    protected $fillable = ['order_id', 'menu_item_id', 'qty', 'price'];

    /**
     * The order this line is part of.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The menu item that was ordered.
     */
    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
