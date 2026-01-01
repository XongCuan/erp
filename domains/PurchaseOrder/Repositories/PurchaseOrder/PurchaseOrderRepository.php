<?php

namespace Domains\PurchaseOrder\Repositories\PurchaseOrder;

use Domains\Core\Repositories\EloquentRepository;
use Domains\PurchaseOrder\Models\PurchaseOrder;

class PurchaseOrderRepository extends EloquentRepository implements PurchaseOrderRepositoryInterface
{
    public function getModel()
    {
        return PurchaseOrder::class;
    }
}

