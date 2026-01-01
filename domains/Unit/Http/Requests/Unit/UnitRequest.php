<?php

namespace Domains\Unit\Http\Requests\Unit;

use Domains\Core\Http\Requests\Request;

class UnitRequest extends Request
{
    protected function methodPost()
    {
        return [
            'unit.name' => ['required', 'string', 'max:255', 'unique:units,name'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\Unit\Models\Unit,id'],
            'unit.name' => ['required', 'string', 'max:255', 'unique:units,name,' . $this->id],
        ];
    }
}


