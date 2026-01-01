<?php

namespace Domains\Debt\Http\Requests\Debt;

use Domains\Core\Enums\DebtStatus;
use Domains\Core\Http\Requests\Request;
use Illuminate\Validation\Rules\Enum;

class DebtRequest extends Request
{
    protected function methodPost()
    {
        return [
            'debt.invoice_number' => ['nullable', 'string', 'max:255'],
            'debt.invoice_date' => ['nullable', 'date'],
            'debt.debt_aging_date' => ['nullable', 'date'],
            'debt.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'debt.sale_leader_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'debt.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'debt.customer_type' => ['nullable', 'integer'],
            'debt.payment_days' => ['nullable', 'integer', 'min:0'],
            'debt.total_po_price' => ['nullable', 'numeric', 'min:0'],
            'debt.vat_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'debt.total_payment_amount' => ['nullable', 'numeric', 'min:0'],
            'debt.advance_payment' => ['nullable', 'numeric', 'min:0'],
            'debt.payment_method' => ['nullable', 'string', 'max:255'],
            'debt.related_pos' => ['nullable', 'string'],
            'debt.accounting_note' => ['nullable', 'string'],
            'debt.status' => ['nullable', new Enum(DebtStatus::class)],
            'attached_file' => ['nullable', 'array'],
            'attached_file.*' => ['file', 'max:10240'], // Max 10MB per file
            'details' => ['nullable', 'array'],
            'details.*.po_detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.order_date' => ['nullable', 'date'],
            'details.*.product_description' => ['nullable', 'string'],
            'details.*.invoice_name' => ['nullable', 'string', 'max:255'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_po_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.vat_amount' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_amount' => ['nullable', 'numeric', 'min:0'],
            'details.*.purchase_order_detail_id' => ['nullable', 'exists:Domains\PurchaseOrder\Models\PurchaseOrderDetail,id'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\Debt\Models\Debt,id'],
            'debt.invoice_number' => ['nullable', 'string', 'max:255', 'unique:Domains\Debt\Models\Debt,invoice_number,' . $this->id],
            'debt.invoice_date' => ['nullable', 'date'],
            'debt.debt_aging_date' => ['nullable', 'date'],
            'debt.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'debt.sale_leader_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'debt.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'debt.customer_type' => ['nullable', 'integer'],
            'debt.payment_days' => ['nullable', 'integer', 'min:0'],
            'debt.total_po_price' => ['nullable', 'numeric', 'min:0'],
            'debt.vat_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'debt.total_payment_amount' => ['nullable', 'numeric', 'min:0'],
            'debt.advance_payment' => ['nullable', 'numeric', 'min:0'],
            'debt.payment_method' => ['nullable', 'string', 'max:255'],
            'debt.related_pos' => ['nullable', 'string'],
            'debt.accounting_note' => ['nullable', 'string'],
            'debt.status' => ['nullable', new Enum(DebtStatus::class)],
            'attached_file' => ['nullable', 'array'],
            'attached_file.*' => ['file', 'max:10240'],
            'details' => ['nullable', 'array'],
            'details.*.po_detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.order_date' => ['nullable', 'date'],
            'details.*.product_description' => ['nullable', 'string'],
            'details.*.invoice_name' => ['nullable', 'string', 'max:255'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_po_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.vat_amount' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_amount' => ['nullable', 'numeric', 'min:0'],
            'details.*.purchase_order_detail_id' => ['nullable', 'exists:Domains\PurchaseOrder\Models\PurchaseOrderDetail,id'],
        ];
    }
}

