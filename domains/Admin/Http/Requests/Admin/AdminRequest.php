<?php

namespace Domains\Admin\Http\Requests\Admin;

use Domains\Core\Enums\AdminRole;
use Domains\Core\Http\Requests\Request;
use Illuminate\Validation\Rules\Enum;

class AdminRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        $rules = [
            'admin.username' => ['nullable', 'string', 'max:100', 'unique:Domains\Admin\Models\Admin,username'],
            'admin.email' => ['required', 'email', 'unique:Domains\Admin\Models\Admin,email'],
            'admin.fullname' => ['required', 'string'],
            'admin.phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:Domains\Admin\Models\Admin,phone'],
            'admin.password' => ['required', 'string', 'confirmed'],
            'admin.role' => ['required',new Enum(AdminRole::class)],
        ];
        
        // Nếu là LEADER_SALE hoặc LEADER_INTER, validate team
        $role = $this->input('admin.role');
        if (in_array($role, [AdminRole::LEADER_SALE->value, AdminRole::LEADER_INTER->value])) {
            $rules['team_name'] = ['nullable', 'string', 'max:255'];
            $rules['team_member_ids'] = ['nullable', 'array'];
            $rules['team_member_ids.*'] = ['exists:Domains\Admin\Models\Admin,id'];
        }
        
        return $rules;
    }

    protected function methodPut()
    {
        $rules = [
            'id' => ['required', 'exists:Domains\Admin\Models\Admin,id'],
            'admin.username' => ['required', 'string', 'max:100', 'unique:Domains\Admin\Models\Admin,username,'.$this->id],
            'admin.email' => ['required', 'email', 'unique:Domains\Admin\Models\Admin,email,'.$this->id],
            'admin.fullname' => ['required', 'string'],
            'admin.phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:Domains\Admin\Models\Admin,phone,'.$this->id],
            'admin.password' => ['nullable', 'string', 'confirmed'],
            'admin.role' => ['required',new Enum(AdminRole::class)],
        ];
        
        // Nếu là LEADER_SALE hoặc LEADER_INTER, validate team
        $role = $this->input('admin.role');
        if (in_array($role, [AdminRole::LEADER_SALE->value, AdminRole::LEADER_INTER->value])) {
            $rules['team_name'] = ['nullable', 'string', 'max:255'];
            $rules['team_member_ids'] = ['nullable', 'array'];
            $rules['team_member_ids.*'] = ['exists:Domains\Admin\Models\Admin,id'];
        }
        
        return $rules;
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        // Nếu là super admin thì bỏ role
        if($this->input('admin.is_superadmin', false))
        {
            $this->merge([
                'admin' => array_merge($this->input('admin', []), ['role' => null])
            ]);
        }
        
        // Nếu có role thì bỏ super admin
        if($this->input('admin.role') && $this->input('admin.role') !== '')
        {
            $this->merge([
                'admin' => array_merge($this->input('admin', []), ['is_superadmin' => false])
            ]);
        }
    }
}