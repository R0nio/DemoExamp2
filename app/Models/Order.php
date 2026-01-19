<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $guarded = [];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function furniture(): BelongsTo
    {
        return $this->belongsTo(Furnitures::class, 'furnitures_id');
    }
}
