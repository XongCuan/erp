<?php

return [
    Domains\Core\Enums\DefaultStatus::class => [
        Domains\Core\Enums\DefaultStatus::Published->value => 'Đã xuất bản',
        Domains\Core\Enums\DefaultStatus::Draft->value => 'Bản nháp'
    ],
    Domains\Core\Enums\AdminRole::class => [
        Domains\Core\Enums\AdminRole::ADMIN->value => 'Admin',
        Domains\Core\Enums\AdminRole::SALE->value => 'Sale',
        Domains\Core\Enums\AdminRole::INTER->value => 'Inter',
        Domains\Core\Enums\AdminRole::LEADER_SALE->value => 'Leader Sale',
        Domains\Core\Enums\AdminRole::LEADER_INTER->value => 'Leader Inter',
        Domains\Core\Enums\AdminRole::ACCOUNTANT->value => 'Kế toán',
    ],
           Domains\Core\Enums\CustomerType::class => [
               Domains\Core\Enums\CustomerType::EU->value => 'EU',
               Domains\Core\Enums\CustomerType::TM->value => 'TM',
               Domains\Core\Enums\CustomerType::CN->value => 'CN',
           ],
           Domains\Core\Enums\QuoteRequestStatus::class => [
               Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value => 'Đang phân Inter',
               Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value => 'Đã phân Inter',
               Domains\Core\Enums\QuoteRequestStatus::GETTING_PRICE->value => 'Đang lấy giá',
               Domains\Core\Enums\QuoteRequestStatus::INTER_INPUT_PRICE->value => 'Inter đã nhập giá',
               Domains\Core\Enums\QuoteRequestStatus::INTER_HAS_PRICE->value => 'Inter đã có giá',
               Domains\Core\Enums\QuoteRequestStatus::QUOTED_TO_SALE->value => 'Đã báo giá Sale',
               Domains\Core\Enums\QuoteRequestStatus::QUOTED_TO_CUSTOMER->value => 'Đã báo giá khách',
               Domains\Core\Enums\QuoteRequestStatus::CANCELLED->value => 'Hủy yêu cầu',
               Domains\Core\Enums\QuoteRequestStatus::NOT_COMPETITIVE->value => 'Không cạnh tranh',
               Domains\Core\Enums\QuoteRequestStatus::PO_RECEIVED->value => 'Đã có PO',
               Domains\Core\Enums\QuoteRequestStatus::REQUEST_REQUOTE->value => 'Yêu cầu báo giá lại',
               Domains\Core\Enums\QuoteRequestStatus::REQUEST_SALE_CONFIRM->value => 'Yêu cầu Sale CONFIRM',
               Domains\Core\Enums\QuoteRequestStatus::SALE_CONFIRMED->value => 'Sale đã CONFIRM',
               Domains\Core\Enums\QuoteRequestStatus::CANNOT_QUOTE->value => 'Không báo giá được',
           ],
           Domains\Core\Enums\PurchaseOrderStatus::class => [
               Domains\Core\Enums\PurchaseOrderStatus::RESERVE_FOR_PO->value => 'Đặt chỗ cho PO',
               Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER->value => 'Đã Phân Inter đặt hàng',
               Domains\Core\Enums\PurchaseOrderStatus::INVOICE_ISSUED->value => 'Đã xuất HĐ',
               Domains\Core\Enums\PurchaseOrderStatus::WAITING_SALE_LEADER_APPROVAL->value => 'Đợi Sale Leader Duyệt',
               Domains\Core\Enums\PurchaseOrderStatus::STOCKED->value => 'Đã nhập kho',
               Domains\Core\Enums\PurchaseOrderStatus::ORDERING->value => 'Đang đặt hàng',
               Domains\Core\Enums\PurchaseOrderStatus::COMPLETED->value => 'Hoàn thành',
               Domains\Core\Enums\PurchaseOrderStatus::WAITING_DELIVERY_FROM_MANUFACTURER->value => 'Đợi giao hàng từ hãng',
               Domains\Core\Enums\PurchaseOrderStatus::SALES_REQUEST_INVOICE->value => 'Sales yêu cầu xuất HĐ',
               Domains\Core\Enums\PurchaseOrderStatus::CEO_CANCELLED->value => 'CEO Hủy đơn đặt hàng',
               Domains\Core\Enums\PurchaseOrderStatus::WAITING_ADMIN_APPROVAL->value => 'Chờ Admin duyệt',
               Domains\Core\Enums\PurchaseOrderStatus::WAITING_ACCOUNTANT_APPROVAL->value => 'Chờ Kế toán duyệt',
               Domains\Core\Enums\PurchaseOrderStatus::SALE_LEADER_REJECTED->value => 'Leader không duyệt',
               Domains\Core\Enums\PurchaseOrderStatus::INTER_CONFIRMED->value => 'Inter xác nhận',
           ],
           Domains\Core\Enums\DebtStatus::class => [
               Domains\Core\Enums\DebtStatus::UNPAID->value => 'Chưa thanh toán',
               Domains\Core\Enums\DebtStatus::PARTIALLY_PAID->value => 'Đang thanh toán',
               Domains\Core\Enums\DebtStatus::COMPLETED->value => 'Hoàn thành',
           ],
       ];