<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductOption extends Model
{
    protected $fillable = [
        'product_id',
        'size',        // ← Tambahkan ini
        'color',       // ← Tambahkan ini
        'stock'        // ← Tambahkan ini
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
