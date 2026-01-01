<?php

namespace Domains\Debt\Models;

use Domains\Admin\Models\Admin;
use Domains\Core\Enums\DebtStatus;
use Domains\Core\Traits\ModelTrait;
use Domains\Customer\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'debt_aging_date',
        'sale_id',
        'sale_leader_id',
        'customer_id',
        'customer_type',
        'payment_days',
        'total_po_price',
        'vat_percent',
        'total_payment_amount',
        'advance_payment',
        'due_date_warning',
        'related_pos',
        'remaining_amount',
        'status',
        'payment_method',
        'accounting_note',
        'attached_file',
    ];

    protected function casts(): array
    {
        return [
            'status' => DebtStatus::class,
            'invoice_date' => 'date',
            'debt_aging_date' => 'date',
            'customer_type' => 'integer',
            'payment_days' => 'integer',
            'total_po_price' => 'decimal:2',
            'vat_percent' => 'decimal:2',
            'total_payment_amount' => 'decimal:2',
            'advance_payment' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'attached_file' => 'array',
            'related_pos' => 'string',
        ];
    }

    /**
     * Get the sale admin
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'sale_id');
    }

    /**
     * Get the sale leader admin
     */
    public function saleLeader(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'sale_leader_id');
    }

    /**
     * Get the customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the debt details
     */
    public function details(): HasMany
    {
        return $this->hasMany(DebtDetail::class);
    }

    /**
     * Get the debt payments
     */
    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    /**
     * Calculate remaining amount based on payments
     */
    public function calculateRemainingAmount(): float
    {
        $totalPaid = $this->payments()->sum('payment_amount');
        return max(0, $this->total_payment_amount - $totalPaid - $this->advance_payment);
    }

    /**
     * Update status based on remaining amount
     */
    public function updateStatus(): void
    {
        $remaining = $this->calculateRemainingAmount();
        
        if ($remaining <= 0) {
            $this->status = DebtStatus::COMPLETED;
            $this->due_date_warning = 'Hoàn thành';
        } elseif ($remaining < $this->total_payment_amount) {
            $this->status = DebtStatus::PARTIALLY_PAID;
        } else {
            $this->status = DebtStatus::UNPAID;
        }
        
        $this->remaining_amount = $remaining;
        $this->save();
    }
}

