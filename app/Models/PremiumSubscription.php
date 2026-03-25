<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'plan', 'price', 'starts_at', 'expires_at', 'is_active', 'payment_method', 'transaction_id'])]
class PremiumSubscription extends Model
{
    use HasFactory;

    protected $casts = [
        'price' => 'decimal:2',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive()
    {
        return $this->is_active && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
