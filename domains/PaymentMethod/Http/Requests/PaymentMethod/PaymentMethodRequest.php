<?php

namespace Domains\PaymentMethod\Http\Requests\PaymentMethod;

use Domains\Core\Http\Requests\Request;

class PaymentMethodRequest extends Request
{
    protected function methodPost()
    {
        return [
            'payment_method.name' => ['required', 'string', 'max:255', 'unique:payment_methods,name'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\PaymentMethod\Models\PaymentMethod,id'],
            'payment_method.name' => ['required', 'string', 'max:255', 'unique:payment_methods,name,' . $this->id],
        ];
    }
}


