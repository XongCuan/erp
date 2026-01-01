<?php

namespace Domains\Unit\Models;

use Domains\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'name',
    ];
}


