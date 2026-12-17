<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flower extends Model
{
    protected $fillable = [
        'product_id',
        'size',
        'price',
        'flower_group_id',
    ];

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<FlowerGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(FlowerGroup::class, 'flower_group_id');
    }
}
