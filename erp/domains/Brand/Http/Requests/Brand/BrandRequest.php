<?php

namespace Domains\Brand\Http\Requests\Brand;

use Domains\Core\Http\Requests\Request;

class BrandRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'brand.name' => ['required', 'string', 'max:255', 'unique:Domains\Brand\Models\Brand,name'],
            'admin_ids' => ['nullable', 'array'],
            'admin_ids.*' => ['exists:Domains\Admin\Models\Admin,id'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\Brand\Models\Brand,id'],
            'brand.name' => ['required', 'string', 'max:255', 'unique:Domains\Brand\Models\Brand,name,' . $this->id],
            'admin_ids' => ['nullable', 'array'],
            'admin_ids.*' => ['exists:Domains\Admin\Models\Admin,id'],
        ];
    }
}

