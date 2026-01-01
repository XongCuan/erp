<?php

namespace Domains\PaymentMethod\Models;

use Domains\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'name',
    ];
}

