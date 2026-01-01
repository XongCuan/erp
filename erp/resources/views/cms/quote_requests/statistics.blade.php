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
    .refresh-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .refresh-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
    }
    .refresh-btn:active {
        transform: translateY(0);
    }
    .refresh-btn i {
        font-size: 18px;
    }
    .chart-container {
        background: white;
        padding: 0;
        overflow: hidden;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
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
    .chart-title i {
        font-size: 20px;
    }
    .chart-content {
        padding: 24px;
    }
    .date-filter {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 24px;
        border: 1px solid #e5e7eb;
    }
    .date-filter-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .date-filter label {
        font-weight: 600;
        color: #374151;
        margin: 0;
        white-space: nowrap;
    }
    .date-input-wrapper {
        position: relative;
        display: inline-block;
    }
    .date-input-wrapper input {
        padding: 8px 12px 8px 40px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        min-width: 160px;
        transition: all 0.2s;
    }
    .date-input-wrapper input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .date-input-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        pointer-events: none;
    }
    .filter-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .filter-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
    }
    .filter-btn:active {
        transform: translateY(0);
    }
    .filter-btn i {
        font-size: 16px;
    }
    #chart {
        min-height: 500px;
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

    .page-head {
        display: none;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    @media (max-width: 768px) {
        .page-header-section {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        .date-filter-row {
            flex-direction: column;
            align-items: stretch;
        }
        .date-input-wrapper {
            width: 100%;
        }
        .date-input-wrapper input {
            width: 100%;
        }
        .filter-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="page-body statistics-page">
    <div class="container-xl">

        <div class="row">
            <div class="col-12">
                <div class="chart-container">
                    <div class="chart-header">
                        <div class="chart-title">
                            <span>Số lượng yêu cầu báo giá</span>
                        </div>
                    </div>
                    
                    <div class="chart-content">
                        <div class="date-filter">
                            <div class="date-filter-row">
                                <label>Chọn ngày :</label>
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="date" id="fromDate" class="form-control">
                                </div>
                                <label>Đến</label>
                                <div class="date-input-wrapper">
                                    <i class="ti ti-calendar"></i>
                                    <input type="date" id="toDate" class="form-control">
                                </div>
                                <button type="button" id="filterBtn" class="filter-btn">
                                    <i class="ti ti-filter"></i>
                                    <span>Lọc</span>
                                </button>
                            </div>
                        </div>

                        <div style="position: relative;">
                            <div class="loading-overlay" id="loadingOverlay">
                                <div class="spinner"></div>
                            </div>
                            <div id="chart"></div>
                        </div>
                    </div>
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
    let chart;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Set default dates (last 30 days)
    const today = new Date();
    const thirtyDaysAgo = new Date();
    thirtyDaysAgo.setDate(today.getDate() - 30);
    
    document.getElementById('fromDate').value = thirtyDaysAgo.toISOString().split('T')[0];
    document.getElementById('toDate').value = today.toISOString().split('T')[0];

    function showLoading() {
        document.getElementById('loadingOverlay').classList.add('active');
    }

    function hideLoading() {
        document.getElementById('loadingOverlay').classList.remove('active');
    }

    function loadChart() {
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;

        if (!fromDate || !toDate) {
            alert('Vui lòng chọn khoảng thời gian');
            return;
        }

        if (fromDate > toDate) {
            alert('Ngày bắt đầu phải nhỏ hơn hoặc bằng ngày kết thúc');
            return;
        }

        showLoading();

        fetch('{{ route("cms.quote_request.get-statistics-data") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                from_date: fromDate,
                to_date: toDate
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                updateChart(data.data);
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

    function updateChart(chartData) {
        // Calculate max values for Y-axis with smart scaling
        const actualMaxDaily = Math.max(...chartData.daily_counts);
        const actualMaxCumulative = Math.max(...chartData.cumulative_counts);
        
        // Smart scaling for daily counts - ensure visibility even with small data
        let maxDaily;
        if (actualMaxDaily === 0) {
            maxDaily = 10; // Show scale even if no data
        } else if (actualMaxDaily <= 5) {
            maxDaily = Math.ceil(actualMaxDaily * 1.5); // Add 50% padding for small values
        } else if (actualMaxDaily <= 20) {
            maxDaily = Math.ceil(actualMaxDaily / 5) * 5 + 5; // Round up to nearest 5 + padding
        } else if (actualMaxDaily <= 50) {
            maxDaily = Math.ceil(actualMaxDaily / 10) * 10 + 10; // Round up to nearest 10 + padding
        } else {
            maxDaily = Math.ceil(actualMaxDaily / 20) * 20; // Round up to nearest 20
        }
        
        // Smart scaling for cumulative counts
        let maxCumulative;
        if (actualMaxCumulative === 0) {
            maxCumulative = 1000;
        } else if (actualMaxCumulative <= 100) {
            maxCumulative = Math.ceil(actualMaxCumulative * 1.3);
        } else if (actualMaxCumulative <= 1000) {
            maxCumulative = Math.ceil(actualMaxCumulative / 100) * 100 + 100;
        } else if (actualMaxCumulative <= 10000) {
            maxCumulative = Math.ceil(actualMaxCumulative / 1000) * 1000 + 1000;
        } else {
            maxCumulative = Math.ceil(actualMaxCumulative / 10000) * 10000;
        }
        
        const options = {
            series: [
                {
                    name: 'Số lượng yêu cầu báo giá',
                    type: 'column',
                    data: chartData.daily_counts
                },
                {
                    name: 'Lũy kế yêu cầu báo giá',
                    type: 'line',
                    data: chartData.cumulative_counts
                }
            ],
            chart: {
                height: 500,
                type: 'line',
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                },
                zoom: {
                    enabled: false
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            stroke: {
                width: [0, 3],
                curve: 'smooth'
            },
            markers: {
                size: [0, 4],
                colors: ['#2563eb', '#10b981'],
                strokeWidth: [0, 2],
                strokeColors: ['#2563eb', '#10b981'],
                hover: {
                    size: [0, 6]
                }
            },
            plotOptions: {
                bar: {
                    columnWidth: '60%',
                    dataLabels: {
                        position: 'top'
                    },
                    borderRadius: 4
                }
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [0],
                formatter: function(val) {
                    return val > 0 ? val : '';
                },
                offsetY: -5,
                style: {
                    fontSize: '11px',
                    fontWeight: 600,
                    colors: ['#2563eb']
                }
            },
            labels: chartData.dates,
            xaxis: {
                type: 'category',
                labels: {
                    rotate: -45,
                    rotateAlways: true,
                    style: {
                        fontSize: '11px'
                    }
                }
            },
            yaxis: [
                {
                    title: {
                        text: 'Số lượng',
                        style: {
                            color: '#2563eb',
                            fontSize: '12px'
                        }
                    },
                    min: 0,
                    max: maxDaily,
                    tickAmount: maxDaily <= 10 ? 5 : (maxDaily <= 50 ? 5 : 5),
                    forceNiceScale: true,
                    labels: {
                        style: {
                            colors: '#2563eb',
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return Math.round(val);
                        }
                    }
                },
                {
                    opposite: true,
                    title: {
                        text: 'Lũy kế',
                        style: {
                            color: '#10b981',
                            fontSize: '12px'
                        }
                    },
                    min: 0,
                    max: maxCumulative,
                    tickAmount: 5,
                    forceNiceScale: true,
                    labels: {
                        style: {
                            colors: '#10b981',
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val.toLocaleString('vi-VN');
                        }
                    }
                }
            ],
            colors: ['#2563eb', '#10b981'],
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                markers: {
                    width: 12,
                    height: 12,
                    radius: 6
                },
                itemMargin: {
                    horizontal: 20
                }
            },
            tooltip: {
                shared: true,
                intersect: false,
                x: {
                    formatter: function(val, { dataPointIndex, w }) {
                        // Return the date label instead of index
                        return w.globals.labels[dataPointIndex] || val;
                    }
                },
                y: {
                    formatter: function(val, { seriesIndex }) {
                        if (seriesIndex === 0) {
                            return 'Số lượng yêu cầu báo giá: ' + val;
                        } else {
                            return 'Lũy kế yêu cầu báo giá: ' + val.toLocaleString('vi-VN');
                        }
                    }
                },
                marker: {
                    show: true
                },
                style: {
                    fontSize: '12px',
                    fontFamily: 'inherit'
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 3,
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: true
                    }
                },
                padding: {
                    top: 0,
                    right: 0,
                    bottom: 0,
                    left: 0
                }
            },
            annotations: {
                points: chartData.dates.map((date, index) => ({
                    x: date,
                    y: chartData.cumulative_counts[index],
                    yAxisIndex: 1,
                    marker: {
                        size: 0
                    },
                    label: {
                        text: chartData.cumulative_counts[index].toLocaleString('vi-VN'),
                        style: {
                            color: '#10b981',
                            fontSize: '11px',
                            fontWeight: 600,
                            background: 'transparent',
                            borderWidth: 0
                        },
                        offsetY: -30
                    }
                }))
            }
        };

        if (chart) {
            chart.updateOptions(options);
        } else {
            chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();
        }
    }

    // Load chart on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadChart();
    });

    // Filter button click
    document.getElementById('filterBtn').addEventListener('click', function() {
        loadChart();
    });

    // Refresh button click
    document.getElementById('refreshBtn').addEventListener('click', function() {
        const btn = this;
        const icon = btn.querySelector('i');
        icon.style.animation = 'spin 0.8s linear';
        setTimeout(() => {
            icon.style.animation = '';
        }, 800);
        loadChart();
    });

    // Enter key on date inputs
    document.getElementById('fromDate').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            loadChart();
        }
    });

    document.getElementById('toDate').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            loadChart();
        }
    });

    // Change event on date inputs
    document.getElementById('fromDate').addEventListener('change', function() {
        const toDate = document.getElementById('toDate').value;
        if (toDate && this.value > toDate) {
            document.getElementById('toDate').value = this.value;
        }
    });

    document.getElementById('toDate').addEventListener('change', function() {
        const fromDate = document.getElementById('fromDate').value;
        if (fromDate && this.value < fromDate) {
            document.getElementById('fromDate').value = this.value;
        }
    });
</script>
@endpush

