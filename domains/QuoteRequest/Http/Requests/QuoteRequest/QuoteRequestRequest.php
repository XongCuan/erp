<?php

namespace Domains\QuoteRequest\Http\Requests\QuoteRequest;

use Domains\Core\Enums\CustomerType;
use Domains\Core\Enums\QuoteRequestStatus;
use Domains\Core\Http\Requests\Request;
use Illuminate\Validation\Rules\Enum;

class QuoteRequestRequest extends Request
{
    protected function methodPost()
    {
        return [
            'quote_request.code' => ['nullable', 'string', 'max:255'],
            'quote_request.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'quote_request.request_date' => ['nullable', 'date'],
            'quote_request.brand_id' => ['required', 'exists:Domains\Brand\Models\Brand,id'],
            'quote_request.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'quote_request.status' => ['nullable', new Enum(QuoteRequestStatus::class)],
            'quote_request.sales_leader_quote_date' => ['nullable', 'date'],
            'quote_request.customer_type' => ['nullable', new Enum(CustomerType::class)],
            'quote_request.new_consultant' => ['nullable', 'string', 'max:255'],
            'quote_request.spare_parts' => ['nullable', 'boolean'],
            'quote_request.project' => ['nullable', 'string', 'max:255'],
            'attached_files' => ['nullable', 'array'],
            'attached_files.*' => ['file', 'max:10240'], // Max 10MB per file
            'inter_ids' => ['nullable', 'array'],
            'inter_ids.*' => ['exists:Domains\Admin\Models\Admin,id'],
            'details' => ['nullable', 'array'],
            'details.*.detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.code' => ['nullable', 'string', 'max:255'],
            'details.*.sale_description' => ['nullable', 'string'],
            'details.*.inter_description' => ['nullable', 'string'],
            'details.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.origin' => ['nullable', 'string', 'max:255'],
            'details.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total' => ['nullable', 'numeric', 'min:0'],
            'details.*.currency' => ['nullable', 'string', 'max:10'],
            'details.*.delivery_time' => ['nullable', 'string', 'max:255'],
            'details.*.sale_note' => ['nullable', 'string'],
            'details.*.sale_manager_note' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'quote_request.code' => ['nullable', 'string', 'max:255', 'unique:Domains\QuoteRequest\Models\QuoteRequest,code,' . $this->id],
            'quote_request.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'quote_request.request_date' => ['nullable', 'date'],
            'quote_request.brand_id' => ['required', 'exists:Domains\Brand\Models\Brand,id'],
            'quote_request.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'quote_request.status' => ['nullable', new Enum(QuoteRequestStatus::class)],
            'quote_request.sales_leader_quote_date' => ['nullable', 'date'],
            'quote_request.customer_type' => ['nullable', new Enum(CustomerType::class)],
            'quote_request.new_consultant' => ['nullable', 'string', 'max:255'],
            'quote_request.spare_parts' => ['nullable', 'boolean'],
            'quote_request.project' => ['nullable', 'string', 'max:255'],
            'attached_files' => ['nullable', 'array'],
            'attached_files.*' => ['file', 'max:10240'], // Max 10MB per file
            'inter_ids' => ['nullable', 'array'],
            'inter_ids.*' => ['exists:Domains\Admin\Models\Admin,id'],
            'details' => ['nullable', 'array'],
            'details.*.detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.code' => ['nullable', 'string', 'max:255'],
            'details.*.sale_description' => ['nullable', 'string'],
            'details.*.inter_description' => ['nullable', 'string'],
            'details.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.origin' => ['nullable', 'string', 'max:255'],
            'details.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total' => ['nullable', 'numeric', 'min:0'],
            'details.*.currency' => ['nullable', 'string', 'max:10'],
            'details.*.delivery_time' => ['nullable', 'string', 'max:255'],
            'details.*.sale_note' => ['nullable', 'string'],
            'details.*.sale_manager_note' => ['nullable', 'string'],
        ];
    }
}

