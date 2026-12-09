<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Спека 038: строка списка «Цветы»; название видно только в админке.
class FlowerGroup extends Model
{
    protected $fillable = ['name'];

    /**
     * @return HasMany<Flower, $this>
     */
    public function flowers(): HasMany
    {
        return $this->hasMany(Flower::class);
    }
}
