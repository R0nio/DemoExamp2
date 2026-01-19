<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Furnitures extends Model
{
    protected $guarded = [];

    public function Orders(): HasMany
    {
        return $this->hasMany(Order::class, 'furnitures_id');
    }
}
