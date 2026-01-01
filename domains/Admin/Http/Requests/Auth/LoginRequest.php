<?php

namespace Domains\Admin\Http\Requests\Auth;

use Domains\Core\Http\Requests\Request;

class LoginRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'username' => 'required',
            'password' => 'required'
        ];
    }
}