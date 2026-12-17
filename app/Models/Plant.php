<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plant extends Model
{
    protected $fillable = [
        'product_id',
        'length',
        'width',
        'height',
        'price',
    ];

    /**
     * Размеры для витрины и корзины: L/W/H в см, пустые не показываются.
     *
     * @return array<string, int>
     */
    public function sizes(): array
    {
        return array_filter(['L' => $this->length, 'W' => $this->width, 'H' => $this->height]);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
