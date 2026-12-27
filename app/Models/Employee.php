<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * A staff account (table "employees"). The role is "admin" or "operation".
 */
class Employee extends Authenticatable
{
    // Columns that may be mass assigned with create() and update().
    protected $fillable = ['name', 'role', 'password', 'email'];

    // Never include the password in arrays or JSON.
    protected $hidden = ['password'];

    // Hash the password automatically whenever it is set.
    protected $casts = [
        'password' => 'hashed',
    ];
}
