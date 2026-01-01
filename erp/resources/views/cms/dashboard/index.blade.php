@extends('cms.layouts.master')

@push('css')
    <style>
        .dashboard-container {
            padding: 2rem;
            background: white;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
            margin-top: 1rem;
        }

        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .dashboard-card {
            border-radius: 4px;
            padding: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            min-height: 100px;

            height: 100px;
            width: 100%;
            color: #FFF;
            background-color: #0165fe;
            -webkit-transition: all 0.2s ease-in;
            -moz-transition: all 0.2s ease-in;
            -ms-transition: all 0.2s ease-in;
            -o-transition: all 0.2s ease-in;
            transition: all 0.2s ease-in;

        }

        .dashboard-card:hover {
            text-decoration: none;
            background-color: #e22c24;
            -ms-transform: scale(1.1, 1.1);
            -webkit-transform: scale(1.1, 1.1);
            transform: scale(1.05, 1.05);
            -webkit-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.34);
            -moz-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.34);
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.34);
            color: #fff;
        }

        .dashboard-card-icon {
            font-size: 2.5rem;
            flex-shrink: 0;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-card-text {
            font-size: 1.1rem;
            font-weight: 500;
            flex: 1;
        }
    </style>
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="dashboard-container">
                <div class="dashboard-grid">
                    @php
                        $currentAdmin = get_auth_admin();
                        $dashboardItems = [
                            [
                                'title' => 'DỰ ÁN',
                                'route' => 'cms.project.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-list-numbers"></i>',
                                'permission_route' => 'cms.project.index',
                            ],
                            [
                                'title' => 'Yêu cầu tư vấn',
                                'route' => 'cms.consultation.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-help-circle"></i>',
                                'permission_route' => 'cms.consultation.index',
                            ],
                            [
                                'title' => 'Yêu cầu báo giá',
                                'route' => 'cms.quote_request.index',
                                'icon' => '<i class="ti ti-currency-dollar"></i>',
                                'permission_route' => 'cms.quote_request.index',
                            ],
                            [
                                'title' => 'Đơn đặt hàng',
                                'route' => 'cms.purchase_order.index',
                                'icon' => '<i class="ti ti-file-text"></i>',
                                'permission_route' => 'cms.purchase_order.index',
                            ],
                            [
                                'title' => 'Yêu cầu kỹ thuật',
                                'route' => 'cms.technical_request.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-tool"></i>',
                                'permission_route' => 'cms.technical_request.index',
                            ],
                            [
                                'title' => 'Kho',
                                'route' => 'cms.warehouse.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-package"></i>',
                                'permission_route' => 'cms.warehouse.index',
                            ],
                            [
                                'title' => 'Công nợ',
                                'route' => 'cms.debt.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-credit-card"></i>',
                                'permission_route' => 'cms.debt.index',
                            ],
                            [
                                'title' => 'Lịch đặt xe',
                                'route' => 'cms.vehicle_schedule.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-calendar"></i>',
                                'permission_route' => 'cms.vehicle_schedule.index',
                            ],
                            [
                                'title' => 'Giao hàng xe máy',
                                'route' => 'cms.motorcycle_delivery.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-package-export"></i>',
                                'permission_route' => 'cms.motorcycle_delivery.index',
                            ],
                            [
                                'title' => 'Tỷ giá ngoại tệ',
                                'route' => 'cms.exchange_rate.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-arrows-exchange"></i>',
                                'permission_route' => 'cms.exchange_rate.index',
                            ],
                            [
                                'title' => 'Báo cáo thống kê',
                                'route' => 'cms.quote_request.statistics',
                                'icon' => '<i class="ti ti-chart-pie"></i>',
                                'permission_route' => 'cms.quote_request.statistics',
                            ],
                            [
                                'title' => 'Big Data',
                                'route' => 'cms.bigdata.index', // Placeholder - cần tạo route
                                'icon' => '<i class="ti ti-folder"></i>',
                                'permission_route' => 'cms.bigdata.index',
                            ],
                        ];
                    @endphp

                    @foreach ($dashboardItems as $item)
                        @php
                            try {
                                $routeExists = \Illuminate\Support\Facades\Route::has($item['route']);
                            } catch (\Exception $e) {
                                $routeExists = false;
                            }

                            // Chỉ check permission nếu route tồn tại
                            $hasPermission = false;
                            if ($routeExists) {
                                $hasPermission =
                                    $currentAdmin &&
                                    $currentAdmin->checkRouteNameAccessOrSuperAdmin($item['permission_route'], true);
                            }
                        @endphp

                        @if ($routeExists && $hasPermission)
                            <a href="{{ route($item['route']) }}" class="dashboard-card">
                                <div class="dashboard-card-icon">
                                    {!! $item['icon'] !!}
                                </div>
                                <div class="dashboard-card-text">
                                    {{ $item['title'] }}
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
