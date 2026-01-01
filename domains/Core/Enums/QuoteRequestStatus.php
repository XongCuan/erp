<?php

namespace Domains\Core\Enums;

use Domains\Core\Supports\Enum;

enum QuoteRequestStatus: int
{
    use Enum;

    case PENDING_INTER_ASSIGNMENT = 1; // Đang phân Inter
    case INTER_ASSIGNED = 2; // Đã phân Inter
    case GETTING_PRICE = 3; // Đang lấy giá
    case INTER_INPUT_PRICE = 10; // Inter đã nhập giá
    case INTER_HAS_PRICE = 4; // Inter đã có giá
    case QUOTED_TO_SALE = 5; // Đã báo giá Sale
    case QUOTED_TO_CUSTOMER = 6; // Đã báo giá khách
    case CANCELLED = 7; // Hủy yêu cầu
    case NOT_COMPETITIVE = 8; // Không cạnh tranh
    case PO_RECEIVED = 9; // Đã có PO
    case REQUEST_REQUOTE = 11; // Yêu cầu báo giá lại
    case REQUEST_SALE_CONFIRM = 12; // Yêu cầu Sale confirm
    case SALE_CONFIRMED = 13; // Sale đã confirm
    case CANNOT_QUOTE = 14; // Không báo giá được

    public function badge(): string
    {
        return match ($this) {
            self::PENDING_INTER_ASSIGNMENT => 'bg-danger text-white',         // đỏ (đang phân inter)
            self::INTER_ASSIGNED => 'bg-warning text-white',                  // yellow
            self::GETTING_PRICE => 'bg-info text-white',                      // light blue
            self::INTER_INPUT_PRICE => 'bg-primary text-white',               // blue
            self::INTER_HAS_PRICE => 'bg-indigo text-white',                  // indigo
            self::QUOTED_TO_SALE => 'bg-success text-white',                  // green
            self::QUOTED_TO_CUSTOMER => 'bg-teal text-white',                 // teal
            self::CANCELLED => 'bg-dark text-white',                          // black/dark
            self::NOT_COMPETITIVE => 'bg-danger text-white',                  // red
            self::PO_RECEIVED => 'bg-danger text-white',                      // đỏ (đã có PO)
            self::REQUEST_REQUOTE => 'bg-warning text-white',                 // yellow (inverse, as no other yellow)
            self::REQUEST_SALE_CONFIRM => 'bg-info text-white',               // light blue (inverse)
            self::SALE_CONFIRMED => 'bg-success text-white',                  // swapped here from primary to avoid duplicate, light green
            self::CANNOT_QUOTE => 'bg-danger text-dark',                      // red (inverse)
        };
    }
}
