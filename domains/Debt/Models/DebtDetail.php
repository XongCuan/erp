<?php

namespace Domains\Debt\Models;

use Domains\Brand\Models\Brand;
use Domains\Core\Traits\ModelTrait;
use Domains\PurchaseOrder\Models\PurchaseOrderDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtDetail extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'debt_id',
        'po_detail_code',
        'order_date',
        'product_description',
        'invoice_name',
        'brand_id',
        'quantity',
        'unit',
        'unit_price',
        'total_po_price',
        'vat_amount',
        'total_amount',
        'purchase_order_detail_id',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_po_price' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the debt
     */
    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }

    /**
     * Get the brand
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the purchase order detail
     */
    public function purchaseOrderDetail(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderDetail::class);
    }
}

