<?php

namespace Domains\Customer\Models;

use Domains\Admin\Models\Admin;
use Domains\Core\Enums\CustomerType;
use Domains\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'code',
        'short_name',
        'type',
        'name',
        'contact_person',
        'address',
        'phone',
        'position',
        'tax_code',
        'email',
        'payment_method',
        'sale_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => CustomerType::class,
        ];
    }

    /**
     * Get the sale admin who created this customer
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'sale_id');
    }

    /**
     * Get contacts for this customer
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(CustomerContact::class);
    }
}

