<?php

return [
    // [
    //     'title' => 'Dashboard',
    //     'route_name' => 'cms.dashboard',
    //     'icon' => '<i class="ti ti-home"></i>',
    //     'sub' => []
    // ],
    
    [
        'title' => 'Nhân viên',
        'route_name' => '',
        'icon' => '<i class="ti ti-user"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.admin.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.admin.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Yêu cầu báo giá',
        'route_name' => '',
        'icon' => '<i class="ti ti-file-invoice"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.quote_request.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.quote_request.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Đơn đặt hàng',
        'route_name' => '',
        'icon' => '<i class="ti ti-shopping-cart"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.purchase_order.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.purchase_order.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Công nợ',
        'route_name' => '',
        'icon' => '<i class="ti ti-credit-card"></i>',
        'sub' => [
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.debt.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Thống kê báo cáo',
        'route_name' => '',
        'icon' => '<i class="ti ti-chart-bar"></i>',
        'sub' => [
            [
                'title' => 'Yêu cầu báo giá',
                'route_name' => 'cms.quote_request.statistics',
                'icon' => '<i class="ti ti-file-invoice"></i>'
            ],
            [
                'title' => 'Đơn đặt hàng',
                'route_name' => 'cms.purchase_order.statistics',
                'icon' => '<i class="ti ti-shopping-cart"></i>'
            ],
        ]
    ],

    [
        'title' => 'Hãng',
        'route_name' => '',
        'icon' => '<i class="ti ti-brand-apple"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.brand.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.brand.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Phương thức thanh toán',
        'route_name' => '',
        'icon' => '<i class="ti ti-credit-card"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.payment_method.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.payment_method.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Đơn vị',
        'route_name' => '',
        'icon' => '<i class="ti ti-ruler"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.unit.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.unit.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    [
        'title' => 'Khách hàng',
        'route_name' => '',
        'icon' => '<i class="ti ti-users"></i>',
        'sub' => [
            [
                'title' => 'Thêm',
                'route_name' => 'cms.customer.create',
                'icon' => '<i class="ti ti-plus"></i>'
            ],
            [
                'title' => 'Danh sách',
                'route_name' => 'cms.customer.index',
                'icon' => '<i class="ti ti-list"></i>'
            ],
        ]
    ],

    // [
    //     'title' => 'Cài đặt',
    //     'route_name' => '',
    //     'icon' => '<i class="ti ti-settings"></i>',
    //     'sub' => [
    //         [
    //             'title' => 'Chung',
    //             'route_name' => 'cms.setting.index',
    //             'icon' => '<i class="ti ti-tool"></i>',
    //             'param' => [
    //                 'group' => Domains\Core\Enums\Setting\SettingGroup::General->value,
    //             ],
    //         ],
    //     ]
    // ]
];