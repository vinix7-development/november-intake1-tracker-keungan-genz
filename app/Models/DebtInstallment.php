<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtInstallment extends Model
{
    protected $fillable = [
        'debt_id',
        'installment_number',
        'installment_amount',
        'paid_amount',
        'due_date',
        'paid_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'installment_number' => 'integer',
            'installment_amount' => 'integer',
            'paid_amount' => 'integer',
            'due_date' => 'date',
            'paid_at' => 'date',
        ];
    }

    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }
}
