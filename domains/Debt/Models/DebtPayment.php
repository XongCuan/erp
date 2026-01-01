<?php

namespace Domains\Debt\Models;

use Domains\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtPayment extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'debt_id',
        'payment_date',
        'payment_amount',
        'payment_instance',
        'description',
        'overdue_days',
        'late_payment_fee',
        'attached_file',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'payment_amount' => 'decimal:2',
            'payment_instance' => 'integer',
            'overdue_days' => 'integer',
            'late_payment_fee' => 'decimal:2',
            'attached_file' => 'array',
        ];
    }

    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }

    public function calculateOverdueDays(): int
    {
        if (!$this->payment_date || !$this->debt) {
            return 0;
        }

        $dueDate = $this->debt->debt_aging_date 
            ? $this->debt->debt_aging_date->addDays($this->debt->payment_days)
            : null;

        if (!$dueDate) {
            return 0;
        }

        if ($this->payment_date->greaterThan($dueDate)) {
            return $this->payment_date->diffInDays($dueDate);
        }

        return 0;
    }
}

