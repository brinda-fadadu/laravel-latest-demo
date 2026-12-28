<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SourcingInquiry extends Model
{
    use HasFactory;

    protected $table = 'sourcing_inquiries';

    protected $fillable = [
        'seller_id',
        'sourcing_rfq_id'
    ];

    public function sourcing_rfq(): HasOne
    {
        return $this->hasOne(SourcingRfq::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
