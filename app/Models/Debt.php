<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    protected $fillable = [
        'user_id',
        'provider_name',
        'debt_name',
        'principal',
        'interest_rate',
        'tenor_months',
        'total_interest',
        'total_amount',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'principal' => 'integer',
            'interest_rate' => 'decimal:2',
            'tenor_months' => 'integer',
            'total_interest' => 'integer',
            'total_amount' => 'integer',
            'start_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(DebtInstallment::class);
    }
}
