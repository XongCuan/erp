<?php

namespace Database\Seeders;

use Domains\PaymentMethod\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'Trả trước 100% khi đặt hàng',
            'Trả trước 50% khi đặt hàng/50% trước khi giao hàng',
            'Trả trước 30% khi đặt hàng/70% trước khi giao hàng',
            'Trả sau 100% sau 5 ngày',
            'Trả sau 100% sau 10 ngày',
            'Trả sau 100% sau 15 ngày',
            'Trả sau 100% sau 20 ngày',
            'Trả sau 100% sau 30 ngày',
            'Trả sau 100% sau 45 ngày',
            'Trả sau 100% sau 60 ngày',
            'Trả sau 100% sau 75 ngày',
            'Trả sau 100% sau 90 ngày',
            'Trả sau 100% sau 30 ngày của tháng tiếp theo',
            'Trả trước 100% trước khi giao hàng',
            'Tạm ứng bảo lãnh 30%/ Trả sau 70% sau 30 ngày',
            'Tạm ứng bảo lãnh 30%/ 70% trước khi giao hàng',
            'Trả sau 100% ngay sau khi nhận được hàng',
            'Tạm ứng bảo lãnh 30%/ Thanh toán 70% ngay khi bên mua nhận được bảo lãnh bên bán và trước lúc bên bán giao hàng.',
            'Tạm ứng bảo lãnh 30%/Trả sau 70% sau 30 ngày/5% bảo lãnh bảo hành bởi bên bán.',
            'Trả trước 20% khi đặt hàng/80% trước khi giao hàng',
        ];

        foreach ($defaults as $name) {
            PaymentMethod::firstOrCreate(['name' => $name]);
        }
    }
}

