@php
    $currentAdmin = get_auth_admin();
    $currentStatus = $purchaseOrder->status;
    // So sánh enum bằng value để đảm bảo chính xác
    $statusValue = $currentStatus instanceof \Domains\Core\Enums\PurchaseOrderStatus ? $currentStatus->value : ($currentStatus ?? null);
    
    // So sánh role bằng value để đảm bảo chính xác
    $adminRoleValue = $currentAdmin && $currentAdmin->role ? $currentAdmin->role->value : null;
    $isSale = $adminRoleValue === \Domains\Core\Enums\AdminRole::SALE->value;
    $isLeaderSale = $adminRoleValue === \Domains\Core\Enums\AdminRole::LEADER_SALE->value;
    $isAdmin = $adminRoleValue === \Domains\Core\Enums\AdminRole::ADMIN->value;
    $isInter = $adminRoleValue === \Domains\Core\Enums\AdminRole::INTER->value;
    $isAccountant = $adminRoleValue === \Domains\Core\Enums\AdminRole::ACCOUNTANT->value;
@endphp

<div class="row">
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Số PO'): {{ $purchaseOrder->po_number ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Ngày PO'):
                {{ $purchaseOrder->po_date ? $purchaseOrder->po_date->format('d/m/Y') : '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Nhân viên Sales'):
                {{ ($purchaseOrder->sale->code ?? '') . ($purchaseOrder->sale && $purchaseOrder->sale->code ? ' - ' : '') . ($purchaseOrder->sale->fullname ?? '-') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Ngày đặt hàng'):
                {{ $purchaseOrder->order_date ? $purchaseOrder->order_date->format('d/m/Y') : '-' }}</span>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Khách hàng'): {{ $purchaseOrder->customer->name ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Phương thức thanh toán'):
                {{ $purchaseOrder->payment_method ?? '' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Báo giá'): {{ $purchaseOrder->quoteRequest->code ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span>@lang('Trạng thái chung'):
                {{ $purchaseOrder->status ? $purchaseOrder->status->description() : '-' }}</span>
        </div>
    </div>
</div>

{{-- Hiển thị trạng thái duyệt và ngày --}}
@php
    $currentStatus = $purchaseOrder->status;
    $statusValue = $currentStatus instanceof \Domains\Core\Enums\PurchaseOrderStatus ? $currentStatus->value : ($currentStatus ?? null);
    
    // Sale Leader đã duyệt: khi có sale_leader_approved_at
    $saleLeaderApproved = $purchaseOrder->sale_leader_approved_at !== null;
    
    // Kế toán đã duyệt: khi có accountant_approved_at
    $accountantApproved = $purchaseOrder->accountant_approved_at !== null;
    
    // Admin đã duyệt: khi có ceo_approved_at (dùng để lưu ngày admin duyệt)
    $adminApproved = $purchaseOrder->ceo_approved_at !== null;
@endphp

<div class="row mt-3 mb-3">
    <div class="col-md-3 col-12">
        <div class="d-flex align-items-center">
            <span class="me-2">Sale Leader duyệt :</span>
            @if($saleLeaderApproved)
                <div style="width: 20px; height: 20px; background-color: #000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="ti ti-check" style="color: #fff; font-size: 14px;"></i>
                </div>
            @else
                <input type="checkbox" disabled class="form-check-input" style="width: 20px; height: 20px; cursor: default;">
            @endif
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="d-flex align-items-center">
            <span class="me-2">Kế toán duyệt :</span>
            @if($accountantApproved)
                <div style="width: 20px; height: 20px; background-color: #000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="ti ti-check" style="color: #fff; font-size: 14px;"></i>
                </div>
            @else
                <input type="checkbox" disabled class="form-check-input" style="width: 20px; height: 20px; cursor: default;">
            @endif
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="d-flex align-items-center">
            <span class="me-2">Admin duyệt đặt hàng :</span>
            @if($adminApproved)
                <div style="width: 20px; height: 20px; background-color: #000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="ti ti-check" style="color: #fff; font-size: 14px;"></i>
                </div>
            @else
                <input type="checkbox" disabled class="form-check-input" style="width: 20px; height: 20px; cursor: default;">
            @endif
        </div>
    </div>
</div>

{{-- Hiển thị các ngày --}}
<div class="row mt-3 mb-3">
    <div class="col-md-3 col-12">
        <div class="mb-2">
            <span>Ngày Admin duyệt : {{ $purchaseOrder->ceo_approved_at ? $purchaseOrder->ceo_approved_at->format('d/m/Y') : '' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-2">
            <span>Ngày kế toán duyệt : {{ $purchaseOrder->accountant_approved_at ? $purchaseOrder->accountant_approved_at->format('d/m/Y') : '' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-2">
            <span>Ngày xuất kho : {{ $purchaseOrder->warehouse_export_date ? $purchaseOrder->warehouse_export_date->format('d/m/Y') : '' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-2">
            <span>Ngày hoàn thành : {{ $purchaseOrder->completed_date ? $purchaseOrder->completed_date->format('d/m/Y') : '' }}</span>
        </div>
    </div>
    @if($purchaseOrder->ceo_note)
    <div class="col-12">
        <div class="mb-2">
            <span>CEO note: {{ $purchaseOrder->ceo_note }}</span>
        </div>
    </div>
    @endif
</div>

<div class="mt-0">
    <span class="form-label">@lang('Chi tiết đơn đặt hàng')</span>
    <div class="">
        <div class="ui-jqgrid-view table-responsive">
            <table id="details-grid"></table>
            <div id="details-pager"></div>
        </div>
    </div>
</div>

@if(!$isInter)
<div class="mt-3">
    <span class="form-label">@lang('Phiếu hoa hồng')</span>
    <div class="">
        <div class="ui-jqgrid-view table-responsive">
            <table id="commission-slips-grid"></table>
            <div id="commission-slips-pager"></div>
        </div>
    </div>
</div>
@endif

@if(!$isInter)
<div class="row mt-3">
    <div class="col-md-6 col-12">
        <label class="form-label">@lang('File PO Khách hàng')</label>
        @if($purchaseOrder->customer_po_file && is_array($purchaseOrder->customer_po_file) && count($purchaseOrder->customer_po_file) > 0)
            <div class="d-flex flex-wrap gap-2">
                @foreach($purchaseOrder->customer_po_file as $file)
                    @php
                        $filePath = $file;
                        $filePath = str_replace('/public/', '', $filePath);
                        $filePath = str_replace('public/', '', $filePath);
                        if (!str_starts_with($filePath, '/')) {
                            $filePath = '/' . $filePath;
                        }
                        $fileUrl = asset($filePath);
                        $fileName = basename($filePath);
                        $isImage = preg_match('/\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i', $filePath);
                    @endphp
                    <div class="d-inline-block position-relative" style="border:1px solid #ddd;border-radius:4px;padding:8px;background:#f8f9fa;">
                        @if($isImage)
                            <a href="{{ $fileUrl }}" target="_blank" class="d-block text-decoration-none">
                                <img src="{{ $fileUrl }}" alt="{{ $fileName }}" 
                                     style="max-width: 150px; max-height: 150px; border-radius: 4px; display: block;">
                                <small class="d-block text-center text-muted mt-1" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $fileName }}</small>
                            </a>
                        @else
                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                <i class="ti ti-file"></i>
                                <span style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $fileName }}</span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <small class="text-muted">Chưa có file nào</small>
        @endif
    </div>
    <div class="col-md-6 col-12">
        <label class="form-label">@lang('File nameplate')</label>
        @if($purchaseOrder->nameplate_file && is_array($purchaseOrder->nameplate_file) && count($purchaseOrder->nameplate_file) > 0)
            <div class="d-flex flex-wrap gap-2">
                @foreach($purchaseOrder->nameplate_file as $file)
                    @php
                        $filePath = $file;
                        $filePath = str_replace('/public/', '', $filePath);
                        $filePath = str_replace('public/', '', $filePath);
                        if (!str_starts_with($filePath, '/')) {
                            $filePath = '/' . $filePath;
                        }
                        $fileUrl = asset($filePath);
                        $fileName = basename($filePath);
                        $isImage = preg_match('/\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i', $filePath);
                    @endphp
                    <div class="d-inline-block position-relative" style="border:1px solid #ddd;border-radius:4px;padding:8px;background:#f8f9fa;">
                        @if($isImage)
                            <a href="{{ $fileUrl }}" target="_blank" class="d-block text-decoration-none">
                                <img src="{{ $fileUrl }}" alt="{{ $fileName }}" 
                                     style="max-width: 150px; max-height: 150px; border-radius: 4px; display: block;">
                                <small class="d-block text-center text-muted mt-1" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $fileName }}</small>
                            </a>
                        @else
                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                <i class="ti ti-file"></i>
                                <span style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $fileName }}</span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <small class="text-muted">Chưa có file nào</small>
        @endif
    </div>
</div>
@endif

<div class="mt-4 d-flex justify-content-between btn-action-footer">
    <div>
        <button type="button" class="btn btn-secondary" onclick="window.close() || history.back()">
            @lang('Đóng') (ESC)
        </button>
    </div>
    <div class="d-flex gap-2">
        
        
        {{-- Sale: Xác nhận đặt hàng khi ở trạng thái RESERVE_FOR_PO --}}
        @if($isSale && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::RESERVE_FOR_PO->value)
            <button type="button" class="btn btn-primary" id="btn-sale-confirm-order">
                Xác nhận đặt hàng
            </button>
        @endif
        
        {{-- Sale Leader hoặc Admin: Duyệt hoặc Hủy khi ở trạng thái WAITING_SALE_LEADER_APPROVAL --}}
        @if(($isLeaderSale || $isAdmin) && $statusValue == \Domains\Core\Enums\PurchaseOrderStatus::WAITING_SALE_LEADER_APPROVAL->value)
            <button type="button" class="btn btn-primary" id="btn-leader-approve">
                Duyệt đơn hàng
            </button>
            <button type="button" class="btn btn-danger" id="btn-leader-reject">
                <i class="ti ti-x"></i> Hủy
            </button>
        @endif
        
        {{-- Admin: Duyệt khi ở trạng thái WAITING_ADMIN_APPROVAL --}}
        @if($isAdmin && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::WAITING_ADMIN_APPROVAL->value)
            <button type="button" class="btn btn-primary" id="btn-admin-approve">
                Admin duyệt đơn
            </button>
        @endif
        
        {{-- Kế toán (Admin hoặc Accountant): Duyệt khi ở trạng thái WAITING_ACCOUNTANT_APPROVAL --}}
        @if(($isAdmin || $isAccountant) && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::WAITING_ACCOUNTANT_APPROVAL->value)
            <button type="button" class="btn btn-primary" id="btn-accountant-approve">
                Kế toán duyệt
            </button>
        @endif
        
        {{-- Inter: Lưu và Xác nhận khi ở trạng thái INTER_ASSIGNED_ORDER --}}
        @if($isInter && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER->value)
            <button type="button" class="btn btn-primary" id="btn-inter-save">
                Lưu
            </button>
            <button type="button" class="btn btn-primary" id="btn-inter-confirm">
                Xác nhận
            </button>
        @endif
        
        {{-- Inter: Lưu khi ở trạng thái ORDERING --}}
        @if($isInter && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING->value)
            <button type="button" class="btn btn-primary" id="btn-inter-save">
                Lưu
            </button>
        @endif
        
        {{-- Inter: Đã nhập kho khi ở trạng thái ORDERING --}}
        @if($isInter && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING->value)
            <button type="button" class="btn btn-primary" id="btn-inter-stock">
                Đã nhập kho
            </button>
        @endif
        
        {{-- Sale: Yêu cầu xuất hóa đơn khi ở trạng thái STOCKED --}}
        @if(($isSale || $isLeaderSale) && $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::STOCKED->value)
            <button type="button" class="btn btn-primary" id="btn-sale-request-invoice">
                Yêu cầu xuất hóa đơn
            </button>
        @endif
        
        {{-- Admin/Accountant: Đánh dấu hoàn thành khi ở trạng thái SALES_REQUEST_INVOICE hoặc INVOICE_ISSUED --}}
        @if(($isAdmin || $isAccountant) && ($statusValue === \Domains\Core\Enums\PurchaseOrderStatus::SALES_REQUEST_INVOICE->value || $statusValue === \Domains\Core\Enums\PurchaseOrderStatus::INVOICE_ISSUED->value))
            <button type="button" class="btn btn-primary" id="btn-mark-completed">
                Đánh dấu hoàn thành
            </button>
        @endif
    </div>
</div>

@push('js')
<script>
    $(document).ready(function() {
        var purchaseOrderId = {{ $purchaseOrder->id }};
        var details = {!! json_encode($purchaseOrder->details) !!};
        @if(!$isInter)
        var commissionSlips = {!! json_encode($purchaseOrder->commissionSlips) !!};
        @endif

        // Initialize details grid
        $("#details-grid").jqGrid({
            datatype: "local",
            data: details.map(function(detail, index) {
                return {
                    id: detail.id,
                    detail_code: detail.detail_code || '',
                    quote_request_detail_id: detail.quote_request_detail_id || '',
                    inter_id: detail.inter ? (detail.inter.code + ' - ' + detail.inter.fullname) : '',
                    quote_request_id: detail.quote_request ? detail.quote_request.code : '',
                    product_description: detail.product_description || '',
                    invoice_name_sales: detail.invoice_name_sales || '',
                    brand_id: detail.brand ? detail.brand.name : '',
                    origin: detail.origin || '',
                    unit: detail.unit || '',
                    quoted_quantity: detail.quoted_quantity || 0,
                    customer_order_quantity: detail.customer_order_quantity || 0,
                    currency: detail.currency || '',
                    po_unit_price: detail.po_unit_price || '',
                    total_po_unit_price: detail.total_po_unit_price || '',
                    delivery_time: detail.delivery_time || '',
                    tracking_number: detail.tracking_number || '',
                    booking_number: detail.booking_number || '',
                    com_percent: detail.com_percent || '',
                    com_vnd: detail.com_vnd || '',
                    total_com: detail.total_com || '',
                    sale_note: detail.sale_note || ''
                };
            }),
            colNames: ['ID', 'No', 'Mã chi tiết đơn đặt hàng', 'Mã chi tiết yêu cầu báo giá', 'Inter lấy giá', 
                'Mã yêu cầu báo giá', 'Mô tả sản phẩm', 'Tên xuất hóa đơn_Sales', 'Hãng', 'Xuất xứ', 
                'Đơn vị tính', 'Số lượng báo giá ra', 'Số lượng khách đặt', 'Đơn vị tiền tệ', 
                'Đơn giá PO', 'Tổng đơn giá PO', 'Thời gian giao hàng', 'Tracking number', 'Booking number', 'COM (%)', 'COM (VND)', 
                'Tổng COM', 'Ghi chú sale'
            ],
            colModel: [
                {name: 'id', index: 'id', width: 0, hidden: true, key: true},
                {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                    return options.rowId;
                }},
                {name: 'detail_code', index: 'detail_code', width: 160},
                {name: 'quote_request_detail_id', index: 'quote_request_detail_id', width: 140},
                {name: 'inter_id', index: 'inter_id', width: 180},
                {name: 'quote_request_id', index: 'quote_request_id', width: 140},
                {name: 'product_description', index: 'product_description', width: 350},
                {name: 'invoice_name_sales', index: 'invoice_name_sales', width: 240, editable: {{ ($isInter && ($currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER || $currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING)) ? 'true' : 'false' }}, edittype: 'textarea', editoptions: {
                    rows: 2,
                    dataInit: function(elem) {
                        $(elem).addClass('form-control');
                    }
                }},
                {name: 'brand_id', index: 'brand_id', width: 180},
                {name: 'origin', index: 'origin', width: 140},
                {name: 'unit', index: 'unit', width: 120},
                {name: 'quoted_quantity', index: 'quoted_quantity', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'customer_order_quantity', index: 'customer_order_quantity', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'currency', index: 'currency', width: 120},
                {name: 'po_unit_price', index: 'po_unit_price', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'total_po_unit_price', index: 'total_po_unit_price', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'delivery_time', index: 'delivery_time', width: 180},
                {name: 'tracking_number', index: 'tracking_number', width: 180, editable: {{ ($isInter && ($currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER || $currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING)) ? 'true' : 'false' }}, edittype: 'text', editoptions: {
                    dataInit: function(elem) {
                        $(elem).addClass('form-control');
                    }
                }},
                {name: 'booking_number', index: 'booking_number', width: 180, editable: {{ ($isInter && ($currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER || $currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING)) ? 'true' : 'false' }}, edittype: 'text', editoptions: {
                    dataInit: function(elem) {
                        $(elem).addClass('form-control');
                    }
                }},
                {name: 'com_percent', index: 'com_percent', width: 120, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'com_vnd', index: 'com_vnd', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'total_com', index: 'total_com', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'sale_note', index: 'sale_note', width: 320}
            ],
            rowNum: -1,
            pager: '#details-pager',
            viewrecords: true,
            sortorder: "asc",
            caption: "",
            height: 'auto',
            autowidth: false,
            shrinkToFit: false,
            @if($isInter && ($currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::INTER_ASSIGNED_ORDER || $currentStatus === \Domains\Core\Enums\PurchaseOrderStatus::ORDERING))
            cellEdit: true,
            cellsubmit: 'clientArray',
            @endif
            afterSaveCell: function(rowid, name, val, iRow, iCol) {
                var rowData = $("#details-grid").jqGrid('getRowData', rowid);
                // Auto-calculate totals
                if (name === 'customer_order_quantity' || name === 'po_unit_price') {
                    var qty = parseFloat(rowData.customer_order_quantity) || 0;
                    var price = parseFloat(rowData.po_unit_price) || 0;
                    var total = qty * price;
                    $("#details-grid").jqGrid('setCell', rowid, 'total_po_unit_price', total > 0 ? total : '');
                }
            }
        });

        // Initialize commission slips grid
        @if(!$isInter)
        $("#commission-slips-grid").jqGrid({
            datatype: "local",
            data: commissionSlips.map(function(slip, index) {
                return {
                    id: slip.id,
                    slip_number: slip.slip_number || '',
                    created_date: slip.created_date ? new Date(slip.created_date).toLocaleDateString('vi-VN') : '',
                    contact_person: slip.contact_person || '',
                    recipient_name: slip.recipient_name || '',
                    account_number: slip.account_number || '',
                    bank: slip.bank || '',
                    com_percent_by_contract_value: slip.com_percent_by_contract_value || 0,
                    com_vnd_by_contract_value: slip.com_vnd_by_contract_value || 0,
                    com_inflated_vnd: slip.com_inflated_vnd || 0,
                    total_com_amount: slip.total_com_amount || 0,
                    note: slip.note || '',
                    status: slip.status || 1
                };
            }),
            colNames: ['No', 'Số phiếu', 'Ngày lập', 'Người liên hệ', 'Tên người nhận', 
                'Số tài khoản', 'Ngân hàng', 'COM % theo GTHĐ', 'COM VND theo GTHĐ', 
                'COM nâng khống VNĐ', 'Tổng Số tiền COM', 'Ghi chú', 'Trạng thái'
            ],
            colModel: [
                {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                    return options.rowId;
                }},
                {name: 'slip_number', index: 'slip_number', width: 150},
                {name: 'created_date', index: 'created_date', width: 150},
                {name: 'contact_person', index: 'contact_person', width: 180},
                {name: 'recipient_name', index: 'recipient_name', width: 180},
                {name: 'account_number', index: 'account_number', width: 180},
                {name: 'bank', index: 'bank', width: 180},
                {name: 'com_percent_by_contract_value', index: 'com_percent_by_contract_value', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'com_vnd_by_contract_value', index: 'com_vnd_by_contract_value', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'com_inflated_vnd', index: 'com_inflated_vnd', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'total_com_amount', index: 'total_com_amount', width: 150, align: 'right', formatter: function(cellvalue, options, rowObject) {
                    if (cellvalue == null || cellvalue === '') return '';
                    var num = parseFloat(cellvalue);
                    if (isNaN(num)) return cellvalue;
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }},
                {name: 'note', index: 'note', width: 250},
                {name: 'status', index: 'status', width: 120}
            ],
            rowNum: -1,
            pager: '#commission-slips-pager',
            viewrecords: true,
            sortorder: "asc",
            caption: "",
            height: 'auto',
            autowidth: false,
            shrinkToFit: false
        });
        @endif

        // Workflow action handlers
        var purchaseOrderId = {{ $purchaseOrder->id }};
        var currentStatus = {{ $purchaseOrder->status->value }};
        var token = '{{ csrf_token() }}';

        // Sale: Xác nhận đặt hàng
        $('#btn-sale-confirm-order').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn xác nhận đặt hàng?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.sale-confirm-order', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Leader: Duyệt
        $('#btn-leader-approve').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn duyệt đơn đặt hàng này?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.leader-approve', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Leader: Hủy
        $('#btn-leader-reject').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn hủy đơn đặt hàng này?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.leader-reject', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Admin: Duyệt
        $('#btn-admin-approve').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn duyệt đơn đặt hàng này?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.admin-approve', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Kế toán: Duyệt
        $('#btn-accountant-approve').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn duyệt đơn đặt hàng này?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.accountant-approve', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Inter: Lưu
        $('#btn-inter-save').on('click', function() {
            // Save cell đang edit nếu có
            var editingRowId = $("#details-grid").jqGrid('getGridParam', 'selrow');
            if (editingRowId) {
                $("#details-grid").jqGrid('saveRow', editingRowId);
            }
            
            // Đợi một chút để đảm bảo save xong
            setTimeout(function() {
                // Lấy dữ liệu từ grid
                var details = [];
                var allRowIds = $("#details-grid").jqGrid('getDataIDs');
                
                allRowIds.forEach(function(rowId) {
                    var rowData = $("#details-grid").jqGrid('getRowData', rowId);
                    
                    if (rowData.product_description || rowData.quote_request_detail_id) {
                        // Lấy id từ rowData.id (cột id ẩn)
                        var detailId = rowData.id;
                        
                        // Nếu không có trong rowData.id, thử lấy từ rowId
                        if (!detailId || detailId === '' || detailId === 'undefined') {
                            // Nếu rowId là số, đó chính là detail.id
                            if (rowId && !isNaN(rowId)) {
                                detailId = parseInt(rowId);
                            } else {
                                detailId = null;
                            }
                        } else {
                            // Đảm bảo id là số
                            if (detailId && !isNaN(detailId)) {
                                detailId = parseInt(detailId);
                            } else {
                                detailId = null;
                            }
                        }
                        
                            // Chỉ thêm vào details nếu có id hợp lệ
                            // Inter chỉ được lưu tracking_number, booking_number và invoice_name_sales
                            if (detailId) {
                                details.push({
                                    id: detailId,
                                    tracking_number: rowData.tracking_number || '',
                                    booking_number: rowData.booking_number || '',
                                    invoice_name_sales: rowData.invoice_name_sales || ''
                                });
                            }
                    }
                });

                $.ajax({
                    url: '{{ route('cms.purchase_order.inter-save', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token,
                        details: details
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message || 'Đã lưu thành công');
                            // Reload page sau khi lưu thành công
                            setTimeout(function() {
                                location.reload();
                            }, 500);
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }, 100);
        });

        // Inter: Xác nhận
        $('#btn-inter-confirm').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn xác nhận đặt hàng?')) {
                // Save cell đang edit nếu có
                var editingRowId = $("#details-grid").jqGrid('getGridParam', 'selrow');
                if (editingRowId) {
                    $("#details-grid").jqGrid('saveRow', editingRowId);
                }
                
                // Đợi một chút để đảm bảo save xong
                setTimeout(function() {
                    // Lấy dữ liệu từ grid
                    var details = [];
                    var allRowIds = $("#details-grid").jqGrid('getDataIDs');
                    allRowIds.forEach(function(rowId) {
                        var rowData = $("#details-grid").jqGrid('getRowData', rowId);
                        
                        if (rowData.product_description || rowData.quote_request_detail_id) {
                            // Lấy id từ rowData.id (cột id ẩn)
                            var detailId = rowData.id;
                            
                            // Nếu không có trong rowData.id, thử lấy từ rowId
                            if (!detailId || detailId === '' || detailId === 'undefined') {
                                // Nếu rowId là số, đó chính là detail.id
                                if (rowId && !isNaN(rowId)) {
                                    detailId = parseInt(rowId);
                                } else {
                                    detailId = null;
                                }
                            } else {
                                // Đảm bảo id là số
                                if (detailId && !isNaN(detailId)) {
                                    detailId = parseInt(detailId);
                                } else {
                                    detailId = null;
                                }
                            }
                            
                            // Chỉ thêm vào details nếu có id hợp lệ
                            // Inter chỉ được lưu tracking_number, booking_number và invoice_name_sales
                            if (detailId) {
                                details.push({
                                    id: detailId,
                                    tracking_number: rowData.tracking_number || '',
                                    booking_number: rowData.booking_number || '',
                                    invoice_name_sales: rowData.invoice_name_sales || ''
                                });
                            }
                        }
                    });

                    $.ajax({
                        url: '{{ route('cms.purchase_order.inter-confirm', $purchaseOrder->id) }}',
                        method: 'POST',
                        data: {
                            _token: token,
                            details: details
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message);
                                location.reload();
                            } else {
                                msgError(response.message || 'Có lỗi xảy ra');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Có lỗi xảy ra';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                        }
                    });
                }, 100);
            }
        });

        // Inter: Đã nhập kho
        $('#btn-inter-stock').on('click', function() {
            if (confirm('Bạn có chắc chắn hàng đã nhập kho?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.inter-stock', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Sale: Yêu cầu xuất hóa đơn
        $('#btn-sale-request-invoice').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn yêu cầu xuất hóa đơn?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.sale-request-invoice', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });

        // Admin/Accountant: Đánh dấu hoàn thành
        $('#btn-mark-completed').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn đánh dấu đơn hàng này là hoàn thành?')) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.mark-completed', $purchaseOrder->id) }}',
                    method: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message);
                            location.reload();
                        } else {
                            msgError(response.message || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                    }
                });
            }
        });
    });
</script>
@endpush

