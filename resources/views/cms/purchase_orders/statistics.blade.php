@extends('cms.layouts.master')

@push('libs-css')
    <link href="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.css" rel="stylesheet">
@endpush

@push('css')
    <style>
        .statistics-page {
            padding: 20px 0;
        }

        .page-header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .chart-container {
            background: white;
            padding: 0;
            overflow: hidden;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
            margin-bottom: 24px;
        }

        .chart-header {
            background: #002b6deb;
            color: white;
            padding: 10px 15px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chart-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-content {
            padding: 24px;
        }

        .date-filter {
            margin-bottom: 24px;
        }

        .date-filter-row {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 6px;
            justify-content: center;
        }

        .date-filter label {
            font-weight: 600;
            color: #374151;
            margin: 0;
            white-space: nowrap;
            font-size: 12px;
        }

        .date-filter select,
        .date-filter input {
            padding: 3px 8px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 12px;
        }

        .date-input-wrapper {
            position: relative;
            display: inline-block;
        }

        .date-input-wrapper input {
            padding: 3px 6px 3px 28px;
            border-radius: 3px;
            font-size: 12px;
            transition: all 0.2s;
            min-width: 140px;
        }

        .date-input-wrapper i {
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            pointer-events: none;
            font-size: 14px;
        }

        .filter-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 4px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .filter-btn:hover {
            background: #1d4ed8;
        }

        .donut-chart-container {
            display: flex;
            gap: 24px;
            margin-bottom: 24px;
            align-items: stretch;
            flex-wrap: wrap;
        }

        @media (max-width: 1200px) {
            .donut-chart-container {
                gap: 16px;
            }
        }

        @media (max-width: 768px) {
            .donut-chart-container {
                flex-direction: column;
                gap: 16px;
            }

            .donut-chart-wrapper {
                width: 100%;
            }
        }

        .donut-chart-wrapper {
            flex: 1;
            background: white;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .donut-chart-header {
            background: #002b6deb;
            color: white;
            padding: 10px 15px;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .donut-chart-content {
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            flex: 1;
            min-height: 350px;
            overflow: hidden;
            padding-top: 0;
        }

        @media (max-width: 768px) {
            .donut-chart-content {
                padding: 16px 12px;
                min-height: auto;
            }
        }

        .donut-chart {
            width: 100%;
            min-height: 300px;
            overflow: hidden;
            position: relative;
            max-width: 100%;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .donut-chart svg {
            max-width: 100%;
            height: auto;
        }

        .donut-chart .apexcharts-canvas {
            max-width: 100%;
        }

        @media (max-width: 768px) {
            .donut-chart {
                min-height: 250px;
                width: 100%;
            }
        }

        .donut-legend {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 16px;
            padding-top: 8px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 50%;
        }

        .stats-table-container {
            background: white;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
            margin-bottom: 24px;
            overflow: hidden;
        }

        .stats-table-header {
            background: #002b6deb;
            color: white;
            padding: 10px 15px;
            font-weight: 600;
            font-size: 14px;
        }

        .stats-table-content {
            padding: 0px;
            overflow-x: auto;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e5e7eb;
        }

        .stats-table th,
        .stats-table td {
            padding: 6px;
            text-align: left;
            border: 1px solid #e5e7eb;
        }

        .stats-table th {
            background: #f8f9fa;
            font-weight: 600;
            position: sticky;
            top: 0;
            cursor: pointer;
            user-select: none;
            border-bottom: 2px solid #d1d5db;
        }

        .stats-table th:hover {
            background: #e9ecef;
        }

        .stats-table tr[style*="background-color: #f8f9fa"] {
            font-style: italic;
        }

        .stats-table td:first-child,
        .stats-table th:first-child {
            text-align: left;
        }

        .stats-table .total-column {
            background-color: #f0f9ff;
            font-weight: 700;
            color: #1e40af;
            border-left: 2px solid #3b82f6;
            text-align: right;
        }

        .stats-table th.total-column-header {
            background-color: #dbeafe;
            font-weight: 700;
            color: #1e40af;
            border-left: 2px solid #3b82f6;
            text-align: right;
        }

        .loading-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 10;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e5e7eb;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .expand-icon {
            cursor: pointer;
            margin-right: 8px;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

        /* Fix dataLabels color for donut charts */
        .apexcharts-datalabel-text,
        .apexcharts-datalabels text,
        .apexcharts-datalabel,
        text.apexcharts-datalabel-text {
            fill: #ffffff !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            stroke: rgba(0, 0, 0, 0.3) !important;
            stroke-width: 0.5px !important;
        }

        /* Remove gaps between donut segments - use very small stroke to prevent missing segments */
        .apexcharts-pie-series path,
        .apexcharts-donut-series path {
            stroke-width: 1px !important;
            stroke: #ffffff !important;
        }

        .page-head {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="page-body statistics-page">
        <div class="container-xl">
            <!-- Company-wide Revenue Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <div class="chart-title">
                        <span>Doanh số đặt hàng của cả công ty</span>
                    </div>
                </div>
                <div class="chart-content">
                    <div class="date-filter">
                        <div class="date-filter-row">
                            <label>Chọn tháng :</label>
                            <div class="date-input-wrapper">
                                <i class="ti ti-calendar"></i>
                                <input type="month" id="fromMonthFilter" class="form-control" lang="en">
                            </div>
                            <label>Đến</label>
                            <div class="date-input-wrapper">
                                <i class="ti ti-calendar"></i>
                                <input type="month" id="toMonthFilter" class="form-control" lang="en">
                            </div>
                            <button type="button" id="filterBtn" class="filter-btn">Lọc</button>
                        </div>
                    </div>
                    <div style="position: relative;">
                        <div class="loading-overlay" id="loadingOverlay">
                            <div class="spinner"></div>
                        </div>
                        <div id="companyRevenueChart"></div>
                    </div>
                </div>
            </div>

            <!-- Donut Charts -->
            <div class="donut-chart-container">
                <!-- Sales Revenue by Sales Group -->
                <div class="donut-chart-wrapper">
                    <div class="donut-chart-header">
                        Doanh số đặt hàng theo nhóm sales
                    </div>
                    <div class="chart-content">
                        <div class="date-filter" style="margin-bottom: 12px;">
                            <div class="date-filter-row">
                                {{-- <label>Chọn tháng :</label> --}}
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="fromMonthDonut1" class="form-control" lang="en">
                                </div>
                                <label>Đến</label>
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="toMonthDonut1" class="form-control" lang="en">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="donut-chart-content">
                        <div id="salesGroupRevenueChart" class="donut-chart"></div>
                        <div id="salesGroupRevenueLegend" class="donut-legend"></div>
                    </div>
                </div>

                <!-- PO Count by Sales Group -->
                <div class="donut-chart-wrapper">
                    <div class="donut-chart-header">
                        Số lượng PO theo nhóm sales
                    </div>
                    <div class="chart-content">
                        <div class="date-filter" style="margin-bottom: 12px;">
                            <div class="date-filter-row">
                                {{-- <label>Chọn tháng :</label> --}}
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="fromMonthDonut2" class="form-control" lang="en">
                                </div>
                                <label>Đến</label>
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="toMonthDonut2" class="form-control" lang="en">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="donut-chart-content">
                        <div id="salesGroupCountChart" class="donut-chart"></div>
                        <div id="salesGroupCountLegend" class="donut-legend"></div>
                    </div>
                </div>

                <!-- PO Count by Customer Type -->
                <div class="donut-chart-wrapper">
                    <div class="donut-chart-header">
                        Số lượng PO theo loại khách hàng
                    </div>
                    <div class="chart-content">
                        <div class="date-filter" style="margin-bottom: 12px;">
                            <div class="date-filter-row">
                                {{-- <label>Chọn tháng :</label> --}}
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="fromMonthDonut3" class="form-control" lang="en">
                                </div>
                                <label>Đến</label>
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="month" id="toMonthDonut3" class="form-control" lang="en">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="donut-chart-content">
                        <div id="customerTypeCountChart" class="donut-chart"></div>
                        <div id="customerTypeCountLegend" class="donut-legend"></div>
                    </div>
                </div>
            </div>

            <!-- Statistics by Sales Staff -->
            <div class="stats-table-container">
                <div class="stats-table-header">
                    Thống kê theo từng nhân viên sale
                </div>
                <div class="chart-content">
                    <div class="date-filter">
                        <div class="date-filter-row">
                            <label>Chọn năm :</label>
                            <input type="number" id="yearFilterSales" value="{{ now()->year }}" min="2020"
                                max="2100">
                            <button type="button" id="filterBtnSales" class="filter-btn">Lọc</button>
                        </div>
                    </div>
                    <div class="stats-table-content">
                        <div id="salesStatsTable"></div>
                    </div>
                </div>
            </div>

            <!-- Statistics by Brand -->
            <div class="stats-table-container">
                <div class="stats-table-header">
                    Thống kê theo Hãng
                </div>
                <div class="chart-content">
                    <div class="date-filter">
                        <div class="date-filter-row">
                            <label>Chọn năm :</label>
                            <input type="number" id="yearFilterBrand" value="{{ now()->year }}" min="2020"
                                max="2100">
                            <label>--Chọn Hãng--</label>
                            <select id="brandFilter">
                                <option value="">Tất cả</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" id="filterBtnBrand" class="filter-btn">Lọc</button>
                        </div>
                    </div>
                    <div class="stats-table-content">
                        <div id="brandStatsTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('libs-js')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
@endpush

@push('js')
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let companyRevenueChart, salesGroupRevenueChart, salesGroupCountChart, customerTypeCountChart;

        function showLoading() {
            document.getElementById('loadingOverlay').classList.add('active');
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.remove('active');
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('vi-VN').format(value);
        }

        // Initialize default dates
        function initDefaultDates() {
            const today = new Date();
            const currentMonth = String(today.getMonth() + 1).padStart(2, '0');
            const currentYear = today.getFullYear();
            const defaultMonth = `${currentYear}-${currentMonth}`;

            // Set default dates for main filter
            const fromMonthFilter = document.getElementById('fromMonthFilter');
            const toMonthFilter = document.getElementById('toMonthFilter');
            if (fromMonthFilter && !fromMonthFilter.value) {
                fromMonthFilter.value = defaultMonth;
            }
            if (toMonthFilter && !toMonthFilter.value) {
                toMonthFilter.value = defaultMonth;
            }

            // Set default dates for donut charts
            const fromMonthDonut1 = document.getElementById('fromMonthDonut1');
            const toMonthDonut1 = document.getElementById('toMonthDonut1');
            if (fromMonthDonut1 && !fromMonthDonut1.value) {
                fromMonthDonut1.value = defaultMonth;
            }
            if (toMonthDonut1 && !toMonthDonut1.value) {
                toMonthDonut1.value = defaultMonth;
            }

            const fromMonthDonut2 = document.getElementById('fromMonthDonut2');
            const toMonthDonut2 = document.getElementById('toMonthDonut2');
            if (fromMonthDonut2 && !fromMonthDonut2.value) {
                fromMonthDonut2.value = defaultMonth;
            }
            if (toMonthDonut2 && !toMonthDonut2.value) {
                toMonthDonut2.value = defaultMonth;
            }

            const fromMonthDonut3 = document.getElementById('fromMonthDonut3');
            const toMonthDonut3 = document.getElementById('toMonthDonut3');
            if (fromMonthDonut3 && !fromMonthDonut3.value) {
                fromMonthDonut3.value = defaultMonth;
            }
            if (toMonthDonut3 && !toMonthDonut3.value) {
                toMonthDonut3.value = defaultMonth;
            }
        }

        function loadStatistics() {
            const fromMonth = document.getElementById('fromMonthFilter').value;
            const toMonth = document.getElementById('toMonthFilter').value;

            // Input type="month" already returns YYYY-MM format
            const fromMonthFormatted = fromMonth || '';
            const toMonthFormatted = toMonth || '';

            // Extract year from fromMonth if available, otherwise use current year
            const year = fromMonth ? fromMonth.split('-')[0] : new Date().getFullYear().toString();

            showLoading();

            fetch('{{ route('cms.purchase_order.get-statistics-data') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        year: year,
                        from_month: fromMonthFormatted,
                        to_month: toMonthFormatted
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        updateCharts(data.data);
                    } else {
                        alert('Có lỗi xảy ra: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi tải dữ liệu');
                });
        }

        function updateCharts(data) {
            // Update company revenue chart
            const months = ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];

            // Ensure arrays exist and have values
            const monthlyRevenue = data.monthly_revenue || Array(12).fill(0);
            const cumulativeRevenue = data.cumulative_revenue || Array(12).fill(0);

            const maxRevenue = Math.max(...monthlyRevenue, 1);
            const maxCumulative = Math.max(...cumulativeRevenue, 1);

            const companyRevenueOptions = {
                series: [{
                        name: 'Doanh số',
                        type: 'column',
                        data: monthlyRevenue
                    },
                    {
                        name: 'Lũy kế Doanh số',
                        type: 'line',
                        data: cumulativeRevenue
                    }
                ],
                chart: {
                    height: 500,
                    type: 'line',
                    toolbar: {
                        show: true
                    }
                },
                stroke: {
                    width: [0, 3],
                    curve: 'smooth'
                },
                plotOptions: {
                    bar: {
                        columnWidth: '60%',
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    enabledOnSeries: [0],
                    formatter: function(val) {
                        return val > 0 ? formatCurrency(val) : '';
                    }
                },
                labels: months,
                xaxis: {
                    type: 'category',
                    labels: {
                        rotate: -45
                    }
                },
                yaxis: [{
                        title: {
                            text: 'Doanh số'
                        },
                        min: 0,
                        max: maxRevenue * 1.2,
                        labels: {
                            formatter: function(val) {
                                return formatCurrency(val);
                            }
                        }
                    },
                    {
                        opposite: true,
                        title: {
                            text: 'Lũy kế'
                        },
                        min: 0,
                        max: maxCumulative * 1.2,
                        labels: {
                            formatter: function(val) {
                                return formatCurrency(val);
                            }
                        }
                    }
                ],
                colors: ['#2563eb', '#10b981'],
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center'
                },
                tooltip: {
                    shared: true,
                    y: {
                        formatter: function(val, {
                            seriesIndex
                        }) {
                            return seriesIndex === 0 ?
                                'Doanh số: ' + formatCurrency(val) :
                                'Lũy kế: ' + formatCurrency(val);
                        }
                    }
                },
                annotations: {
                    points: cumulativeRevenue.map((val, index) => ({
                        x: months[index],
                        y: val,
                        yAxisIndex: 1,
                        marker: {
                            size: 0
                        },
                        label: {
                            text: formatCurrency(val),
                            style: {
                                color: '#10b981',
                                fontSize: '11px',
                                fontWeight: 600
                            },
                            offsetY: -30
                        }
                    })).filter(point => point.y > 0) // Only show annotations for non-zero values
                }
            };

            if (companyRevenueChart) {
                companyRevenueChart.updateOptions(companyRevenueOptions);
            } else {
                companyRevenueChart = new ApexCharts(document.querySelector("#companyRevenueChart"), companyRevenueOptions);
                companyRevenueChart.render();
            }

            // Update donut charts - load separately with their own filters
            loadDonutCharts();

            // Update sales stats table
            updateSalesStatsTable(data.sales_stats, data.year);

            // Update brand stats table
            loadBrandStats();
        }

        function updateDonutChart(chartId, legendId, data, labelType) {
            // Always show chart, even if no data
            const colors = ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'];

            // If no data, create empty chart
            if (!data || data.length === 0) {
                const options = {
                    series: [1],
                    chart: {
                        type: 'donut',
                        height: 300,
                        offsetX: 0,
                        offsetY: 0,
                        events: {
                            dataPointSelection: function(event, chartContext, config) {
                                return false; // Disable selection
                            }
                        }
                    },
                    labels: ['Không có dữ liệu'],
                    colors: ['#e5e7eb'],
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 1,
                        colors: ['#ffffff']
                    },
                    states: {
                        hover: {
                            filter: {
                                type: 'none'
                            }
                        },
                        active: {
                            filter: {
                                type: 'none'
                            }
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                expandOnClick: false,
                                labels: {
                                    show: true,
                                    name: {
                                        show: false
                                    },
                                    value: {
                                        show: true,
                                        fontSize: '20px',
                                        fontWeight: 700,
                                        color: '#6b7280',
                                        formatter: function() {
                                            return '0';
                                        }
                                    },
                                    total: {
                                        show: true,
                                        label: labelType || 'Tổng',
                                        fontSize: '14px',
                                        fontWeight: 600,
                                        color: '#9ca3af',
                                        formatter: function() {
                                            return '0';
                                        }
                                    }
                                }
                            },
                            expandOnClick: false
                        }
                    },
                    tooltip: {
                        enabled: false
                    },
                    responsive: [{
                        breakpoint: 768,
                        options: {
                            chart: {
                                height: 250
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '55%'
                                    }
                                }
                            }
                        }
                    }, {
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 220
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '50%'
                                    }
                                }
                            }
                        }
                    }]
                };

                let chart = window[chartId + 'Instance'];
                if (chart) {
                    chart.updateOptions(options);
                } else {
                    const chartEl = document.getElementById(chartId);
                    if (chartEl) {
                        chart = new ApexCharts(chartEl, options);
                        chart.render();
                        window[chartId + 'Instance'] = chart;
                    }
                }

                // Update legend
                const legendEl = document.getElementById(legendId);
                if (legendEl) {
                    legendEl.innerHTML =
                        '<div class="legend-item"><div class="legend-color" style="background-color: #e5e7eb"></div><span>Không có dữ liệu: 0</span></div>';
                }
                return;
            }

            const total = data.reduce((sum, item) => sum + (parseFloat(item.revenue || item.count || 0)), 0);

            const chartData = data.map((item, index) => ({
                name: item.name,
                value: parseFloat(item.revenue || item.count || 0),
                percentage: total > 0 ? ((parseFloat(item.revenue || item.count || 0) / total * 100).toFixed(
                    1)) : '0.0'
            }));

            const options = {
                series: chartData.map(d => parseFloat(d.value) || 0),
                chart: {
                    type: 'donut',
                    height: 300,
                    width: '100%',
                    offsetX: 0,
                    offsetY: 0,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                labels: chartData.map(d => d.name),
                colors: colors.slice(0, chartData.length),
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        const numVal = parseFloat(val) || 0;
                        return numVal.toFixed(1) + '%';
                    },
                    style: {
                        fontSize: '14px',
                        fontWeight: 700,
                        colors: ['#ffffff']
                    },
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 1,
                        left: 1,
                        blur: 1,
                        opacity: 0.3
                    }
                },
                stroke: {
                    show: true,
                    width: 1,
                    colors: ['#ffffff']
                },
                states: {
                    hover: {
                        filter: {
                            type: 'none'
                        }
                    },
                    active: {
                        filter: {
                            type: 'none'
                        }
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            expandOnClick: false,
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '14px',
                                    fontWeight: 600,
                                    color: '#374151'
                                },
                                value: {
                                    show: true,
                                    fontSize: '20px',
                                    fontWeight: 700,
                                    color: '#1e293b',
                                    formatter: function(val) {
                                        return formatCurrency(val);
                                    }
                                },
                                total: {
                                    show: true,
                                    label: labelType,
                                    fontSize: '14px',
                                    fontWeight: 600,
                                    color: '#6b7280',
                                    formatter: function() {
                                        return formatCurrency(total);
                                    }
                                }
                            }
                        },
                        expandOnClick: false
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return formatCurrency(val);
                        }
                    }
                },
                responsive: [{
                    breakpoint: 1200,
                    options: {
                        chart: {
                            height: 280
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '58%'
                                }
                            }
                        }
                    }
                }, {
                    breakpoint: 768,
                    options: {
                        chart: {
                            height: 250
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '55%'
                                }
                            }
                        },
                        dataLabels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    }
                }, {
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 220
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '50%'
                                }
                            }
                        },
                        dataLabels: {
                            style: {
                                fontSize: '11px'
                            }
                        }
                    }
                }]
            };

            let chart = window[chartId + 'Instance'];
            if (chart) {
                chart.updateOptions(options);
                // Resize chart to fit container
                setTimeout(() => {
                    if (chart && typeof chart.resize === 'function') {
                        chart.resize();
                    }
                }, 100);
                // Force update dataLabels color after update
                setTimeout(() => {
                    const chartEl = document.querySelector("#" + chartId);
                    if (chartEl) {
                        const dataLabelTexts = chartEl.querySelectorAll(
                            '.apexcharts-datalabel-text, .apexcharts-datalabels text');
                        dataLabelTexts.forEach(text => {
                            text.setAttribute('fill', '#ffffff');
                            text.style.fontWeight = '700';
                            text.style.fontSize = '14px';
                        });
                    }
                }, 150);
            } else {
                chart = new ApexCharts(document.querySelector("#" + chartId), options);
                chart.render().then(() => {
                    // Resize chart to fit container
                    setTimeout(() => {
                        if (chart && typeof chart.resize === 'function') {
                            chart.resize();
                        }
                    }, 100);
                    // Force set white color for dataLabels after render
                    setTimeout(() => {
                        const chartEl = document.querySelector("#" + chartId);
                        if (chartEl) {
                            const dataLabelTexts = chartEl.querySelectorAll(
                                '.apexcharts-datalabel-text, .apexcharts-datalabels text');
                            dataLabelTexts.forEach(text => {
                                text.setAttribute('fill', '#ffffff');
                                text.style.fontWeight = '700';
                                text.style.fontSize = '14px';
                            });
                        }
                    }, 150);
                });
                window[chartId + 'Instance'] = chart;
            }

            // Update legend
            const legendHtml = chartData.map((item, index) => `
            <div class="legend-item">
                <div class="legend-color" style="background-color: ${colors[index]}"></div>
                <span>${item.name}: ${formatCurrency(item.value)}</span>
            </div>
        `).join('');
            document.getElementById(legendId).innerHTML = legendHtml;
        }

        function updateSalesStatsTable(data, year) {
            if (!data || data.length === 0) {
                document.getElementById('salesStatsTable').innerHTML = '<div class="no-data">Không có dữ liệu</div>';
                return;
            }

            const months = ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];

            let html = '<h4 style="margin-bottom: 16px;">Doanh số</h4>';
            html += '<table class="stats-table"><thead><tr><th>STT</th><th>Nhân viên sale</th>';
            months.forEach(m => html += `<th>${m}</th>`);
            html += '</tr></thead><tbody>';

            let stt = 1;
            let leaderIndex = 0;
            data.forEach((item, index) => {
                // Leader row
                if (item.is_leader) {
                    const hasMembers = item.members && item.members.length > 0;
                    html +=
                        `<tr class="leader-row" data-leader-index="revenue-${leaderIndex}"><td></td><td><span class="expand-icon" data-table="revenue" data-leader-index="${leaderIndex}" style="cursor: ${hasMembers ? 'pointer' : 'default'}; user-select: none;">${hasMembers ? '▶' : ''}</span>${item.name}</td>`;
                    item.monthly_revenue.forEach(rev => {
                        html += `<td>${rev > 0 ? formatCurrency(rev) : '-'}</td>`;
                    });
                    html += '</tr>';

                    // Members rows - hidden by default
                    if (hasMembers) {
                        item.members.forEach(member => {
                            html +=
                                `<tr class="member-row" data-table="revenue" data-leader-index="${leaderIndex}" style="display: none;"><td>${stt++}</td><td style="padding-left: 24px;">${member.name}</td>`;
                            member.monthly_revenue.forEach(rev => {
                                html += `<td>${rev > 0 ? formatCurrency(rev) : '-'}</td>`;
                            });
                            html += '</tr>';
                        });
                    }
                    leaderIndex++;
                } else {
                    // Standalone sale
                    html += `<tr><td>${stt++}</td><td>${item.name}</td>`;
                    item.monthly_revenue.forEach(rev => {
                        html += `<td>${rev > 0 ? formatCurrency(rev) : '-'}</td>`;
                    });
                    html += '</tr>';
                }
            });

            html += '</tbody></table>';

            html += '<h4 style="margin-top: 32px; margin-bottom: 16px;">Số lượng</h4>';
            html += '<table class="stats-table"><thead><tr><th>STT</th><th>Nhân viên sale</th>';
            months.forEach(m => html += `<th>${m}</th>`);
            html += '</tr></thead><tbody>';

            stt = 1;
            leaderIndex = 0;
            data.forEach((item, index) => {
                // Leader row
                if (item.is_leader) {
                    const hasMembers = item.members && item.members.length > 0;
                    html +=
                        `<tr class="leader-row" data-leader-index="count-${leaderIndex}"><td></td><td><span class="expand-icon" data-table="count" data-leader-index="${leaderIndex}" style="cursor: ${hasMembers ? 'pointer' : 'default'}; user-select: none;">${hasMembers ? '▶' : ''}</span>${item.name}</td>`;
                    item.monthly_count.forEach(cnt => {
                        html += `<td>${cnt > 0 ? cnt : '-'}</td>`;
                    });
                    html += '</tr>';

                    // Members rows - hidden by default
                    if (hasMembers) {
                        item.members.forEach(member => {
                            html +=
                                `<tr class="member-row" data-table="count" data-leader-index="${leaderIndex}" style="display: none;"><td>${stt++}</td><td style="padding-left: 24px;">${member.name}</td>`;
                            member.monthly_count.forEach(cnt => {
                                html += `<td>${cnt > 0 ? cnt : '-'}</td>`;
                            });
                            html += '</tr>';
                        });
                    }
                    leaderIndex++;
                } else {
                    // Standalone sale
                    html += `<tr><td>${stt++}</td><td>${item.name}</td>`;
                    item.monthly_count.forEach(cnt => {
                        html += `<td>${cnt > 0 ? cnt : '-'}</td>`;
                    });
                    html += '</tr>';
                }
            });

            html += '</tbody></table>';
            document.getElementById('salesStatsTable').innerHTML = html;

            // Add event listeners for expand/collapse
            document.querySelectorAll('.expand-icon').forEach(icon => {
                icon.addEventListener('click', function() {
                    const table = this.getAttribute('data-table');
                    const leaderIndex = this.getAttribute('data-leader-index');
                    const memberRows = document.querySelectorAll(
                        `.member-row[data-table="${table}"][data-leader-index="${leaderIndex}"]`);
                    const isExpanded = memberRows[0] && memberRows[0].style.display !== 'none';

                    memberRows.forEach(row => {
                        row.style.display = isExpanded ? 'none' : 'table-row';
                    });

                    // Update icon
                    this.textContent = isExpanded ? '▶' : '▼';
                });
            });
        }

        function loadBrandStats() {
            const year = document.getElementById('yearFilterBrand').value;
            const brandId = document.getElementById('brandFilter').value;

            fetch('{{ route('cms.purchase_order.get-statistics-data') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        year: year,
                        brand_id: brandId || null
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateBrandStatsTable(data.data.brand_stats, data.data.year);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function updateBrandStatsTable(data, year) {
            if (!data || data.length === 0) {
                document.getElementById('brandStatsTable').innerHTML = '<div class="no-data">Không có dữ liệu</div>';
                return;
            }

            const months = ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];

            let html = '<h4 style="margin-bottom: 16px;">Doanh số</h4>';
            html += '<table class="stats-table" id="brandStatsTableData"><thead><tr>';
            html += '<th style="cursor: pointer;" onclick="sortTable(0)">STT <span style="font-size: 10px;">▲</span></th>';
            html += '<th style="cursor: pointer;" onclick="sortTable(1)">Hãng <span style="font-size: 10px;">▲</span></th>';
            months.forEach(m => html +=
                `<th style="cursor: pointer;" onclick="sortTable(${months.indexOf(m) + 2})">${m} <span style="font-size: 10px;">▲</span></th>`
                );
            html += '<th class="total-column-header">Tổng cộng</th>';
            html += '</tr></thead><tbody>';

            // Sort by total revenue descending
            data.sort((a, b) => b.total_revenue - a.total_revenue);

            data.forEach((brand, index) => {
                const total = brand.monthly_revenue.reduce((sum, val) => sum + val, 0);

                // Main row
                html += `<tr>`;
                html += `<td><span style="color: #ef4444; font-size: 12px;">●</span> ${index + 1}</td>`;
                html += `<td>${brand.name}</td>`;
                brand.monthly_revenue.forEach(rev => {
                    html += `<td>${rev > 0 ? formatCurrency(rev) : '-'}</td>`;
                });
                html += `<td class="total-column">${total > 0 ? formatCurrency(total) : '-'}</td>`;
                html += '</tr>';
            });

            html += '</tbody></table>';
            document.getElementById('brandStatsTable').innerHTML = html;
        }

        let sortDirection = {};

        function sortTable(columnIndex) {
            const table = document.getElementById('brandStatsTableData');
            if (!table) return;

            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            // Get all data rows (no total rows anymore)
            const dataRows = Array.from(tbody.querySelectorAll('tr'));

            // Determine sort direction
            sortDirection[columnIndex] = !sortDirection[columnIndex];
            const isAsc = sortDirection[columnIndex];

            // Sort data rows
            dataRows.sort((a, b) => {
                const aCell = a.cells[columnIndex];
                const bCell = b.cells[columnIndex];

                if (columnIndex === 0) {
                    // Sort by STT
                    const aVal = parseInt(aCell.textContent.trim().replace(/[^\d]/g, ''));
                    const bVal = parseInt(bCell.textContent.trim().replace(/[^\d]/g, ''));
                    return isAsc ? aVal - bVal : bVal - aVal;
                } else if (columnIndex === 1) {
                    // Sort by brand name
                    const aVal = aCell.textContent.trim();
                    const bVal = bCell.textContent.trim();
                    return isAsc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
                } else {
                    // Sort by revenue (including total column)
                    const aVal = parseFloat(aCell.textContent.replace(/[^\d.]/g, '')) || 0;
                    const bVal = parseFloat(bCell.textContent.replace(/[^\d.]/g, '')) || 0;
                    return isAsc ? aVal - bVal : bVal - aVal;
                }
            });

            // Rebuild tbody
            tbody.innerHTML = '';
            dataRows.forEach((row, index) => {
                // Update STT
                const sttCell = row.cells[0];
                if (sttCell) {
                    const sttMatch = sttCell.innerHTML.match(/(<span[^>]*>.*?<\/span>)\s*(\d+)/);
                    if (sttMatch) {
                        sttCell.innerHTML = sttMatch[1] + ' ' + (index + 1);
                    }
                }
                tbody.appendChild(row);
            });

            // Update sort indicators
            const headers = table.querySelectorAll('th');
            headers.forEach((th, idx) => {
                const span = th.querySelector('span');
                if (span) {
                    span.textContent = idx === columnIndex ? (isAsc ? '▲' : '▼') : '▲';
                }
            });
        }

        // Load donut charts
        function loadDonutCharts() {
            const fromMonth1 = document.getElementById('fromMonthDonut1')?.value || '';
            const toMonth1 = document.getElementById('toMonthDonut1')?.value || '';
            const fromMonth2 = document.getElementById('fromMonthDonut2')?.value || '';
            const toMonth2 = document.getElementById('toMonthDonut2')?.value || '';
            const fromMonth3 = document.getElementById('fromMonthDonut3')?.value || '';
            const toMonth3 = document.getElementById('toMonthDonut3')?.value || '';

            // Input type="month" already returns YYYY-MM format

            fetch('{{ route('cms.purchase_order.get-statistics-data') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        from_month: fromMonth1,
                        to_month: toMonth1,
                        from_month_donut2: fromMonth2,
                        to_month_donut2: toMonth2,
                        from_month_donut3: fromMonth3,
                        to_month_donut3: toMonth3
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.data.sales_group_revenue) {
                            updateDonutChart('salesGroupRevenueChart', 'salesGroupRevenueLegend', data.data
                                .sales_group_revenue, 'Doanh số');
                        }
                        if (data.data.sales_group_count) {
                            updateDonutChart('salesGroupCountChart', 'salesGroupCountLegend', data.data
                                .sales_group_count, 'Số lượng');
                        }
                        if (data.data.customer_type_count) {
                            updateDonutChart('customerTypeCountChart', 'customerTypeCountLegend', data.data
                                .customer_type_count, 'Số lượng');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        // Load on page load
        document.addEventListener('DOMContentLoaded', function() {
            initDefaultDates();

            // Event listeners
            const filterBtn = document.getElementById('filterBtn');
            if (filterBtn) {
                filterBtn.addEventListener('click', loadStatistics);
            }

            // Donut chart date change listeners
            const donut1From = document.getElementById('fromMonthDonut1');
            const donut1To = document.getElementById('toMonthDonut1');
            const donut2From = document.getElementById('fromMonthDonut2');
            const donut2To = document.getElementById('toMonthDonut2');
            const donut3From = document.getElementById('fromMonthDonut3');
            const donut3To = document.getElementById('toMonthDonut3');

            if (donut1From && donut1To) {
                donut1From.addEventListener('change', loadDonutCharts);
                donut1To.addEventListener('change', loadDonutCharts);
            }
            if (donut2From && donut2To) {
                donut2From.addEventListener('change', loadDonutCharts);
                donut2To.addEventListener('change', loadDonutCharts);
            }
            if (donut3From && donut3To) {
                donut3From.addEventListener('change', loadDonutCharts);
                donut3To.addEventListener('change', loadDonutCharts);
            }

            const filterBtnSales = document.getElementById('filterBtnSales');
            if (filterBtnSales) {
                filterBtnSales.addEventListener('click', function() {
                    const year = document.getElementById('yearFilterSales').value;
                    fetch('{{ route('cms.purchase_order.get-statistics-data') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                year: year
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                updateSalesStatsTable(data.data.sales_stats, data.data.year);
                            }
                        });
                });
            }

            const filterBtnBrand = document.getElementById('filterBtnBrand');
            if (filterBtnBrand) {
                filterBtnBrand.addEventListener('click', loadBrandStats);
            }

            loadStatistics();
            loadBrandStats();
            loadDonutCharts();

            // Resize charts on window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    // Resize all donut charts
                    const chartIds = ['salesGroupRevenueChart', 'salesGroupCountChart',
                        'customerTypeCountChart'
                    ];
                    chartIds.forEach(chartId => {
                        const chartInstance = window[chartId + 'Instance'];
                        if (chartInstance && typeof chartInstance.resize === 'function') {
                            chartInstance.resize();
                        }
                    });
                    // Resize company revenue chart
                    if (companyRevenueChart && typeof companyRevenueChart.resize === 'function') {
                        companyRevenueChart.resize();
                    }
                }, 250);
            });
        });
    </script>
@endpush
