<?php

namespace Domains\Customer\Repositories\Customer;

use Domains\Customer\Models\Customer;
use Domains\Core\Repositories\EloquentRepository;

class CustomerRepository extends EloquentRepository implements CustomerRepositoryInterface
{
    public function getModel()
    {
        return Customer::class;
    }
}

