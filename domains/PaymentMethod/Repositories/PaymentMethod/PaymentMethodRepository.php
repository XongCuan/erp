<?php

namespace Domains\PaymentMethod\Repositories\PaymentMethod;

use Domains\Core\Repositories\EloquentRepository;
use Domains\PaymentMethod\Models\PaymentMethod;

class PaymentMethodRepository extends EloquentRepository implements PaymentMethodRepositoryInterface
{
    public function getModel()
    {
        return PaymentMethod::class;
    }
}


