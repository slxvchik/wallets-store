<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Manufacturer extends Model
{
    use HasUuids;

    public function leathers(): BelongsToMany
    {
        return $this->belongsToMany(
            Leather::class,
            'manufacturer_leathers',
            'manufacturer_id',
            'leather_id',
        );
    }
}
