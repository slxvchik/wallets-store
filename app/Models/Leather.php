<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Leather extends Model
{
    use HasUuids;

    public function manufacturers(): BelongsToMany
    {
        return $this->belongsToMany(
            Manufacturer::class,
            'manufacturer_leathers',
            'leather_id',
            'manufacturer_id'
        );
    }
}
