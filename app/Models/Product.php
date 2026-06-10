<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'indication',
        'composition',
        'dosage',
        'side_effects',
        'price',
        'stock',
        'image',
        'needs_prescription',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'needs_prescription' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
