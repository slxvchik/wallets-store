<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OfferUnit extends Model
{
    use HasUuids;

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function carts(): BelongsToMany
    {
        return $this->belongsToMany(
            Cart::class,
            'cart_lines',
            'offer_unit_id',
            'cart_id',
        );
    }
}
