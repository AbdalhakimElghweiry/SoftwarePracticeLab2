<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * A customer account (table "customers"). It extends Authenticatable so it can log in.
 */
class Customer extends Authenticatable
{
    // Columns that may be mass assigned with create() and update().
    protected $fillable = ['name', 'phone_number', 'email', 'password'];

    // Never include the password when the model is turned into an array or JSON.
    protected $hidden = ['password'];

    // Hash the password automatically whenever it is set.
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * The items in the customer's cart: many-to-many with menu items through
     * the "cartsitems" table, which also stores the quantity.
     */
    public function cart(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'cartsitems', 'customer_id', 'item_id')
            ->withPivot('qty')
            ->withTimestamps();
    }

    /**
     * A customer has many orders.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
