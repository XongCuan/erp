@extends('cms.layouts.datatable')

@section('datatable')
    @php
        $currentAdmin = get_auth_admin();
        $canCreate = $currentAdmin && (
            $currentAdmin->checkIsSuperAdmin() || 
            ($currentAdmin->role && in_array($currentAdmin->role, [
                \Domains\Core\Enums\AdminRole::ADMIN,
                \Domains\Core\Enums\AdminRole::SALE,
                \Domains\Core\Enums\AdminRole::LEADER_SALE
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
                @if($canCreate)
                    <a href="{{ route('cms.customer.create') }}" class="btn small btn-primary">
                        <i class="ti ti-plus"></i> Nhập KHÁCH HÀNG
                    </a>
                @endif
            </div>
        </div>
        
        <div id="filter-form" style="display: none; background: white; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="filter_code" class="form-label">Mã khách hàng:</label>
                    <input type="text" class="form-control" id="filter_code" name="filter_code" placeholder="Nhập mã khách hàng...">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="filter_name" class="form-label">Tên khách hàng:</label>
                    <input type="text" class="form-control" id="filter_name" name="filter_name" placeholder="Nhập tên khách hàng...">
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
        var code = $('#filter_code').val();
        var name = $('#filter_name').val();
        
        var params = [];
        if (code) params.push('filter_code=' + encodeURIComponent(code));
        if (name) params.push('filter_name=' + encodeURIComponent(name));
        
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
        $('#filter_code').val('');
        $('#filter_name').val('');
        datatable.ajax.url(originalUrl.split('?')[0]).load();
    });
});
</script>
@endpush

