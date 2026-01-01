<?php

namespace Domains\Admin\Repositories\Admin;

use Domains\Admin\Models\Admin;
use Domains\Core\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class AdminRepository extends EloquentRepository implements AdminRepositoryInterface
{

    public function getModel(){
        return Admin::class;
    }


    protected function getQueryBuilderFindByKey($key){
        $this->instance = $this->instance->whereAny([
            'username',
            'phone',
            'fullname',
            'email'
        ], 'LIKE', '%'.$key.'%');
    }
}