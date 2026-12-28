<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Packages extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipping_label_id',
        'package_type',
        'weight',
        'length',
        'width',
        'height',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];


    public function shippingLabel(): BelongsTo
    {
        return $this->belongsTo(ShippingLabel::class);
    }
}
