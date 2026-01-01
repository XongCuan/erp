<?php

namespace Domains\PurchaseOrder\Http\Requests\PurchaseOrder;

use Domains\Core\Enums\PurchaseOrderStatus;
use Domains\Core\Http\Requests\Request;
use Illuminate\Validation\Rules\Enum;

class PurchaseOrderRequest extends Request
{
    protected function methodPost()
    {
        return [
            'purchase_order.po_number' => ['nullable', 'string', 'max:255'],
            'purchase_order.po_date' => ['nullable', 'date'],
            'purchase_order.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'purchase_order.order_date' => ['nullable', 'date'],
            'purchase_order.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'purchase_order.payment_method' => ['nullable', 'exists:payment_methods,name'],
            'purchase_order.quote_request_id' => ['nullable', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'purchase_order.quote_request_ids' => ['required', 'array', 'min:1'],
            'purchase_order.quote_request_ids.*' => ['required', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'purchase_order.status' => ['nullable', new Enum(PurchaseOrderStatus::class)],
            'customer_po_file' => ['nullable', 'array'],
            'customer_po_file.*' => ['file', 'max:10240'], // Max 10MB per file
            'nameplate_file' => ['nullable', 'array'],
            'nameplate_file.*' => ['file', 'max:10240'], // Max 10MB per file
            'details' => ['nullable', 'array'],
            'details.*.detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.quote_request_detail_id' => ['nullable', 'exists:Domains\QuoteRequest\Models\QuoteRequestDetail,id'],
            'details.*.inter_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'details.*.quote_request_id' => ['nullable', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'details.*.product_description' => ['nullable', 'string'],
            'details.*.invoice_name_sales' => ['nullable', 'string', 'max:255'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.origin' => ['nullable', 'string', 'max:255'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.quoted_quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.customer_order_quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.currency' => ['nullable', 'string', 'max:10'],
            'details.*.net_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_net_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.net_unit_price_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_net_unit_price_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.po_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_po_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.delivery_time' => ['nullable', 'string', 'max:255'],
            'details.*.com_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'details.*.com_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_com' => ['nullable', 'numeric', 'min:0'],
            'details.*.sale_note' => ['nullable', 'string'],
            'commission_slips' => ['nullable', 'array'],
            'commission_slips.*.slip_number' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.created_date' => ['nullable', 'date'],
            'commission_slips.*.contact_person' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.recipient_name' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.account_number' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.bank' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.com_percent_by_contract_value' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'commission_slips.*.com_vnd_by_contract_value' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.com_inflated_vnd' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.total_com_amount' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.note' => ['nullable', 'string'],
            'commission_slips.*.status' => ['nullable', 'integer'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:Domains\PurchaseOrder\Models\PurchaseOrder,id'],
            'purchase_order.po_number' => ['nullable', 'string', 'max:255', 'unique:Domains\PurchaseOrder\Models\PurchaseOrder,po_number,' . $this->id],
            'purchase_order.po_date' => ['nullable', 'date'],
            'purchase_order.sale_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'purchase_order.order_date' => ['nullable', 'date'],
            'purchase_order.customer_id' => ['required', 'exists:Domains\Customer\Models\Customer,id'],
            'purchase_order.payment_method' => ['nullable', 'exists:payment_methods,name'],
            'purchase_order.quote_request_id' => ['required', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'purchase_order.status' => ['nullable', new Enum(PurchaseOrderStatus::class)],
            'customer_po_file' => ['nullable', 'array'],
            'customer_po_file.*' => ['file', 'max:10240'],
            'nameplate_file' => ['nullable', 'array'],
            'nameplate_file.*' => ['file', 'max:10240'],
            'details' => ['nullable', 'array'],
            'details.*.detail_code' => ['nullable', 'string', 'max:255'],
            'details.*.quote_request_detail_id' => ['nullable', 'exists:Domains\QuoteRequest\Models\QuoteRequestDetail,id'],
            'details.*.inter_id' => ['nullable', 'exists:Domains\Admin\Models\Admin,id'],
            'details.*.quote_request_id' => ['nullable', 'exists:Domains\QuoteRequest\Models\QuoteRequest,id'],
            'details.*.product_description' => ['nullable', 'string'],
            'details.*.invoice_name_sales' => ['nullable', 'string', 'max:255'],
            'details.*.brand_id' => ['nullable', 'exists:Domains\Brand\Models\Brand,id'],
            'details.*.origin' => ['nullable', 'string', 'max:255'],
            'details.*.unit' => ['nullable', 'string', 'max:50'],
            'details.*.quoted_quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.customer_order_quantity' => ['nullable', 'numeric', 'min:0'],
            'details.*.currency' => ['nullable', 'string', 'max:10'],
            'details.*.net_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_net_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.net_unit_price_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_net_unit_price_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.po_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_po_unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.delivery_time' => ['nullable', 'string', 'max:255'],
            'details.*.com_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'details.*.com_vnd' => ['nullable', 'numeric', 'min:0'],
            'details.*.total_com' => ['nullable', 'numeric', 'min:0'],
            'details.*.sale_note' => ['nullable', 'string'],
            'commission_slips' => ['nullable', 'array'],
            'commission_slips.*.slip_number' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.created_date' => ['nullable', 'date'],
            'commission_slips.*.contact_person' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.recipient_name' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.account_number' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.bank' => ['nullable', 'string', 'max:255'],
            'commission_slips.*.com_percent_by_contract_value' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'commission_slips.*.com_vnd_by_contract_value' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.com_inflated_vnd' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.total_com_amount' => ['nullable', 'numeric', 'min:0'],
            'commission_slips.*.note' => ['nullable', 'string'],
            'commission_slips.*.status' => ['nullable', 'integer'],
        ];
    }
}

