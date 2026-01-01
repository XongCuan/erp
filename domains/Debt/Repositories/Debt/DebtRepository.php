<?php

namespace Domains\Debt\Repositories\Debt;

use Domains\Core\Repositories\EloquentRepository;
use Domains\Debt\Models\Debt;

class DebtRepository extends EloquentRepository implements DebtRepositoryInterface
{
    public function getModel()
    {
        return Debt::class;
    }
}

