<?php

namespace Domains\Customer\Http\Requests\Customer;

use Domains\Core\Enums\CustomerType;
use Domains\Core\Http\Requests\Request;
use Illuminate\Validation\Rules\Enum;

class CustomerRequest extends Request
{
    protected function methodPost()
    {
        return [
            'customer.code' => ['nullable', 'string', 'max:255'],
            'customer.short_name' => ['required', 'string', 'max:18'],
            'customer.type' => ['required', new Enum(CustomerType::class)],
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.contact_person' => ['nullable', 'string', 'max:255'],
            'customer.address' => ['nullable', 'string'],
            'customer.phone' => ['required', 'string', 'max:20'],
            'customer.position' => ['nullable', 'string', 'max:255'],
            'customer.tax_code' => ['nullable', 'string', 'max:255'],
            'customer.email' => ['required', 'email', 'max:255'],
            'customer.payment_method' => ['nullable', 'exists:payment_methods,name'],
            'contacts' => ['nullable', 'array'],
            'contacts.*.fullname' => ['nullable', 'string', 'max:255'],
            'contacts.*.phone' => ['nullable', 'string', 'max:20'],
            'contacts.*.account_number' => ['nullable', 'string', 'max:255'],
            'contacts.*.bank' => ['nullable', 'string', 'max:255'],
            'contacts.*.position' => ['nullable', 'string', 'max:255'],
            'contacts.*.status' => ['nullable', 'boolean'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'customer.code' => ['nullable', 'string', 'max:255', 'unique:Domains\Customer\Models\Customer,code,' . $this->id],
            'customer.short_name' => ['required', 'string', 'max:18'],
            'customer.type' => ['required', new Enum(CustomerType::class)],
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.contact_person' => ['nullable', 'string', 'max:255'],
            'customer.address' => ['nullable', 'string'],
            'customer.phone' => ['required', 'string', 'max:20'],
            'customer.position' => ['nullable', 'string', 'max:255'],
            'customer.tax_code' => ['nullable', 'string', 'max:255'],
            'customer.email' => ['required', 'email', 'max:255'],
            'customer.payment_method' => ['nullable', 'exists:payment_methods,name'],
            'contacts' => ['nullable', 'array'],
            'contacts.*.fullname' => ['nullable', 'string', 'max:255'],
            'contacts.*.phone' => ['nullable', 'string', 'max:20'],
            'contacts.*.account_number' => ['nullable', 'string', 'max:255'],
            'contacts.*.bank' => ['nullable', 'string', 'max:255'],
            'contacts.*.position' => ['nullable', 'string', 'max:255'],
            'contacts.*.status' => ['nullable', 'boolean'],
        ];
    }
}

