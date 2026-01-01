<?php

namespace Domains\Core\Enums;

use Domains\Core\Supports\Enum;

enum PurchaseOrderStatus: int
{
    use Enum;

    case RESERVE_FOR_PO = 1; // Đặt chỗ cho PO
    case INTER_ASSIGNED_ORDER = 2; // Đã Phân Inter đặt hàng
    case INVOICE_ISSUED = 3; // Đã xuất HĐ
    case WAITING_SALE_LEADER_APPROVAL = 4; // Đợi Sale Leader Duyệt
    case STOCKED = 5; // Đã nhập kho
    case ORDERING = 6; // Đang đặt hàng
    case COMPLETED = 7; // Hoàn thành
    case WAITING_DELIVERY_FROM_MANUFACTURER = 8; // Đợi giao hàng từ hãng
    case SALES_REQUEST_INVOICE = 9; // Sales yêu cầu xuất HĐ
    case CEO_CANCELLED = 10; // CEO Hủy đơn đặt hàng
    case WAITING_ADMIN_APPROVAL = 11; // Chờ Admin duyệt
    case WAITING_ACCOUNTANT_APPROVAL = 12; // Chờ Kế toán duyệt
    case SALE_LEADER_REJECTED = 13; // Leader không duyệt
    case INTER_CONFIRMED = 14; // Inter xác nhận

    public function badge(): string
    {
        return match ($this) {
            self::RESERVE_FOR_PO => 'bg-secondary text-white', // Grey
            self::INTER_ASSIGNED_ORDER => 'bg-warning text-white', // Yellow
            self::INVOICE_ISSUED => 'bg-primary text-white', // Blue
            self::WAITING_SALE_LEADER_APPROVAL => 'bg-info text-white', // Dark blue
            self::STOCKED => 'bg-info text-white', // Light blue/cyan
            self::ORDERING => 'bg-warning text-dark', // Orange
            self::COMPLETED => 'bg-success text-white', // Green
            self::WAITING_DELIVERY_FROM_MANUFACTURER => 'bg-danger text-white', // Pink/light red
            self::SALES_REQUEST_INVOICE => 'bg-success text-white', // Green
            self::CEO_CANCELLED => 'bg-danger text-white', // Đỏ cho CEO đã duyệt (Hủy đơn)
            self::WAITING_ADMIN_APPROVAL => 'bg-danger text-white', // Đỏ cho Chờ Admin duyệt
            self::WAITING_ACCOUNTANT_APPROVAL => 'bg-info text-white', // Dark blue
            self::SALE_LEADER_REJECTED => 'bg-danger text-white', // Red
            self::INTER_CONFIRMED => 'bg-warning text-dark', // Orange
        };
    }
}

