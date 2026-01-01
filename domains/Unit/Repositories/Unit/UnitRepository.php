<?php

namespace Domains\Unit\Repositories\Unit;

use Domains\Core\Repositories\EloquentRepository;
use Domains\Unit\Models\Unit;

class UnitRepository extends EloquentRepository implements UnitRepositoryInterface
{
    public function getModel()
    {
        return Unit::class;
    }
}


