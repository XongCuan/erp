<?php

namespace Domains\PurchaseOrder\Models;

use Domains\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionSlip extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'purchase_order_id',
        'slip_number',
        'created_date',
        'contact_person',
        'recipient_name',
        'account_number',
        'bank',
        'com_percent_by_contract_value',
        'com_vnd_by_contract_value',
        'com_inflated_vnd',
        'total_com_amount',
        'note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'created_date' => 'date',
            'com_percent_by_contract_value' => 'decimal:2',
            'com_vnd_by_contract_value' => 'decimal:2',
            'com_inflated_vnd' => 'decimal:2',
            'total_com_amount' => 'decimal:2',
        ];
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}

