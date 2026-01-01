<?php

namespace Domains\Debt\Http\Requests\Debt;

use Domains\Core\Http\Requests\Request;

class DebtPaymentRequest extends Request
{
    protected function methodPost()
    {
        return [
            'debt_id' => ['required', 'exists:Domains\Debt\Models\Debt,id'],
            'payment_date' => ['required', 'date'],
            'payment_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'attached_file' => ['nullable', 'file', 'max:10240'], // Max 10MB
        ];
    }
}

