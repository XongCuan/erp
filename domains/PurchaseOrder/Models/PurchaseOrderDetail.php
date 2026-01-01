<?php

namespace Domains\PurchaseOrder\Models;

use Domains\Admin\Models\Admin;
use Domains\Brand\Models\Brand;
use Domains\Core\Traits\ModelTrait;
use Domains\QuoteRequest\Models\QuoteRequest;
use Domains\QuoteRequest\Models\QuoteRequestDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderDetail extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'purchase_order_id',
        'detail_code',
        'quote_request_detail_id',
        'inter_id',
        'quote_request_id',
        'product_description',
        'invoice_name_sales',
        'brand_id',
        'origin',
        'unit',
        'quoted_quantity',
        'customer_order_quantity',
        'currency',
        'net_unit_price',
        'total_net_unit_price',
        'net_unit_price_vnd',
        'total_net_unit_price_vnd',
        'po_unit_price',
        'total_po_unit_price',
        'delivery_time',
        'tracking_number',
        'booking_number',
        'com_percent',
        'com_vnd',
        'total_com',
        'sale_note',
    ];

    protected function casts(): array
    {
        return [
            'quoted_quantity' => 'decimal:2',
            'customer_order_quantity' => 'decimal:2',
            'net_unit_price' => 'decimal:2',
            'total_net_unit_price' => 'decimal:2',
            'net_unit_price_vnd' => 'decimal:2',
            'total_net_unit_price_vnd' => 'decimal:2',
            'po_unit_price' => 'decimal:2',
            'total_po_unit_price' => 'decimal:2',
            'com_percent' => 'decimal:2',
            'com_vnd' => 'decimal:2',
            'total_com' => 'decimal:2',
        ];
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function quoteRequestDetail(): BelongsTo
    {
        return $this->belongsTo(QuoteRequestDetail::class);
    }

    public function inter(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'inter_id');
    }

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}

