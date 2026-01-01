@extends('cms.layouts.datatable')

@section('title', $pageTitle ?? __('Công nợ'))

@push('libs-css')
    <link href="{{ asset('/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
@endpush

@push('libs-js')
    <script src="{{ asset('/libs/select2/js/select2.min.js') }}"></script>
@endpush

@section('datatable')
    @php
        $currentAdmin = get_auth_admin();
        $canCreate = $currentAdmin && (
            $currentAdmin->checkIsSuperAdmin() || 
            ($currentAdmin->role && in_array($currentAdmin->role, [
                \Domains\Core\Enums\AdminRole::ADMIN,
                \Domains\Core\Enums\AdminRole::SALE,
                \Domains\Core\Enums\AdminRole::LEADER_SALE,
                \Domains\Core\Enums\AdminRole::ACCOUNTANT
            ]))
        );
    @endphp
    
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn small btn-primary" id="btn-toggle-search">
                    <i class="ti ti-search"></i> Tìm kiếm
                </button>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn small btn-primary" id="btn-export">
                    <i class="ti ti-file-export"></i> Export
                </button>
                @if($canCreate)
                    <a href="{{ route('cms.debt.create') }}" class="btn small btn-primary">
                        <i class="ti ti-plus"></i> Nhập CÔNG NỢ
                    </a>
                @endif
            </div>
        </div>
        
        <div id="filter-form" style="display: none; background: white; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="filter_invoice_number" class="form-label">Số hóa đơn:</label>
                    <input type="text" class="form-control" id="filter_invoice_number" name="filter_invoice_number" placeholder="Nhập số hóa đơn">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="filter_customer" class="form-label">Khách hàng:</label>
                    <select class="form-select" id="filter_customer" name="filter_customer">
                        <option value="">-- Chọn khách hàng --</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="filter_status" class="form-label">Trạng thái:</label>
                    <select class="form-select" id="filter_status" name="filter_status">
                        <option value="">-- Chọn trạng thái --</option>
                        <option value="1">Chưa thanh toán</option>
                        <option value="2">Đang thanh toán</option>
                        <option value="3">Hoàn thành</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="button" class="btn small btn-primary" id="btn-search">
                        <i class="ti ti-search"></i> Tìm
                    </button>
                    <button type="button" class="btn small btn-secondary" id="btn-clear-search">
                        <i class="ti ti-x"></i> Xóa tìm
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="table-responsive position-relative">
        {!! $dataTable->table(['class' => 'table table-bordered'], true) !!}
    </div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    var tableId = '{{ $dataTable->getTableAttribute('id') }}';
    var datatable = window.LaravelDataTables[tableId];
    var originalUrl = datatable.ajax.url();
    
    // Toggle filter form
    $('#btn-toggle-search').on('click', function() {
        $('#filter-form').slideToggle();
    });
    
    // Search button
    $('#btn-search').on('click', function() {
        var invoiceNumber = $('#filter_invoice_number').val();
        var customer = $('#filter_customer').val();
        var status = $('#filter_status').val();
        
        var params = [];
        if (invoiceNumber) params.push('filter_invoice_number=' + encodeURIComponent(invoiceNumber));
        if (customer) params.push('filter_customer=' + encodeURIComponent(customer));
        if (status) params.push('filter_status=' + encodeURIComponent(status));
        
        var newUrl = originalUrl;
        if (params.length > 0) {
            var separator = originalUrl.indexOf('?') > -1 ? '&' : '?';
            newUrl = originalUrl.split('?')[0] + separator + params.join('&');
        } else {
            newUrl = originalUrl.split('?')[0];
        }
        
        datatable.ajax.url(newUrl).load();
    });
    
    // Clear search button
    $('#btn-clear-search').on('click', function() {
        $('#filter_invoice_number').val('');
        $('#filter_customer').val('');
        $('#filter_status').val('');
        datatable.ajax.url(originalUrl.split('?')[0]).load();
    });
    
    // Export button
    $('#btn-export').on('click', function() {
        var invoiceNumber = $('#filter_invoice_number').val();
        var customer = $('#filter_customer').val();
        var status = $('#filter_status').val();
        
        var params = [];
        if (invoiceNumber) params.push('filter_invoice_number=' + encodeURIComponent(invoiceNumber));
        if (customer) params.push('filter_customer=' + encodeURIComponent(customer));
        if (status) params.push('filter_status=' + encodeURIComponent(status));
        
        var exportUrl = '{{ route('cms.debt.export') }}';
        if (params.length > 0) {
            exportUrl += '?' + params.join('&');
        }
        
        window.location.href = exportUrl;
    });
});
</script>
@endpush

