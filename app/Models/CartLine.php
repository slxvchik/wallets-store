<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(timestamps: false)]
class CartLine extends Model
{
    use HasUuids;

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function Offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function offerUnit(): BelongsTo
    {
        return $this->belongsTo(OfferUnit::class);
    }
}
