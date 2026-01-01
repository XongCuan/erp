<?php

namespace Domains\Brand\Repositories\Brand;

use Domains\Brand\Models\Brand;
use Domains\Core\Repositories\EloquentRepository;

class BrandRepository extends EloquentRepository implements BrandRepositoryInterface
{
    public function getModel()
    {
        return Brand::class;
    }
}

