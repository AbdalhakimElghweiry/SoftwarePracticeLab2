<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A group of menu items, such as Starters or Drinks (table "sections").
 */
class Section extends Model
{
    // Columns that may be mass assigned with create() and update().
    protected $fillable = ['name'];

    /**
     * A section has many menu items.
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }
}
