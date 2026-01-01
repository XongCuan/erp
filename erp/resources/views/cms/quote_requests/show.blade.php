@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Xem Yêu cầu báo giá'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-body">
                    @include('cms.quote_requests.forms.show-left')
                </div>
            </div>
        </div>
    </div>
@endsection

@push('libs-css')
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/css/ui.jqgrid.min.css">
    <link href="{{ asset('/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
    <style>
        /* CSS cho row được chọn trong jqGrid - dùng selector cụ thể để override CSS của jqGrid */
        #details-grid .ui-jqgrid-btable tr.jqgrow.selected-inter-row td,
        #details-grid .ui-jqgrid-btable tr.jqgrow.selected-inter-row.ui-row-ltr td,
        #details-grid .ui-jqgrid-btable tbody tr.jqgrow.selected-inter-row td,
        #details-grid .ui-jqgrid-btable tbody tr.jqgrow.selected-inter-row.ui-row-ltr td {
            background-color: #dff0d8 !important;
            background: #dff0d8 !important;
            font-weight: bold !important;
        }
        #details-grid .ui-jqgrid-btable tr.jqgrow.unselected-inter-row,
        #details-grid .ui-jqgrid-btable tr.jqgrow.unselected-inter-row.ui-row-ltr,
        #details-grid .ui-jqgrid-btable tbody tr.jqgrow.unselected-inter-row,
        #details-grid .ui-jqgrid-btable tbody tr.jqgrow.unselected-inter-row.ui-row-ltr {
            opacity: 0.7 !important;
        }
    </style>
@endpush

@push('libs-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/js/i18n/grid.locale-vi.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/jquery.jqgrid.min.js"></script>
    <script src="{{ asset('/libs/select2/js/select2.min.js') }}"></script>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            @php
                $flags = $viewFlags ?? [];
                $isInter = $flags['isInter'] ?? false;
                $isInterOnly = $flags['isInterOnly'] ?? false;
                $isSaleOrLeaderSale = $flags['isSaleOrLeaderSale'] ?? false;
                $isLeaderOrAbove = $flags['isLeaderOrAbove'] ?? false;
                $isAdmin = $flags['isAdmin'] ?? false;
                $isLeaderSale = $flags['isLeaderSale'] ?? false;
                $canLeaderEdit = $flags['canLeaderEdit'] ?? false;
                $canEditManagerNote = $flags['canEditManagerNote'] ?? false;
                $canEditLeaderFields = $flags['canEditLeaderFields'] ?? false;
                $canAssignInter = $flags['canAssignInter'] ?? false;
                $canSelectInterQuote = $flags['canSelectInterQuote'] ?? false;
                $canRequestRequote = $flags['canRequestRequote'] ?? false;
                $canRequestConfirm = $flags['canRequestConfirm'] ?? false;
                $canConfirmRequest = $flags['canConfirmRequest'] ?? false;
                $canMarkCannotQuote = $flags['canMarkCannotQuote'] ?? false;
                $canMarkQuotedToSale = $flags['canMarkQuotedToSale'] ?? false;
                $canMarkPOReceived = $flags['canMarkPOReceived'] ?? false;
                $canMarkQuotedToCustomer = $flags['canMarkQuotedToCustomer'] ?? false;
                $canInterConfirmReceived = $flags['canInterConfirmReceived'] ?? false;
                $canSaleEditOriginalFields = $flags['canSaleEditOriginalFields'] ?? false;

                $quoteBrandId = $quoteRequest->brand_id;
                // Chỉ ẩn cột Inter cho Inter, LeaderInter vẫn thấy được
                $showInterColumn = !$isInterOnly;
            @endphp
            
            // Khởi tạo select2 cho inter assignment
            @if($canAssignInter)
                addSelect2('#inter-select-show');
            @endif
            
            // Handle assign inter button
            $('#btn-assign-inter').on('click', function() {
                var $btn = $(this);
                var selectedInterIds = $('#inter-select-show').val();
                
                if (!selectedInterIds || selectedInterIds.length === 0) {
                    msgWarning('Vui lòng chọn ít nhất một inter');
                    return;
                }
                
                if (!confirm('Bạn có chắc chắn muốn phân inter cho yêu cầu báo giá này?')) {
                    return;
                }
                
                $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');
                
                $.ajax({
                    url: '{{ route('cms.quote_request.assign-inter', $quoteRequest->id) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        inter_ids: selectedInterIds
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message || 'Phân inter thành công');
                            setTimeout(function() {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    location.reload();
                                }
                            }, 1000);
                        } else {
                            msgError(response.message || 'Không thể phân inter');
                            $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Phân Inter")');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Lỗi khi phân inter';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                        $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Phân Inter")');
                    }
                });
            });

            var isInter = {{ $isInter ? 'true' : 'false' }};
            var isInterOnly = {{ $isInterOnly ? 'true' : 'false' }};
            var isSaleOrLeaderSale = {{ $isSaleOrLeaderSale ? 'true' : 'false' }};
            var isLeaderSale = {{ $isLeaderSale ? 'true' : 'false' }};
            var isAdmin = {{ $isAdmin ? 'true' : 'false' }};
            var isLeaderOrAbove = {{ $isLeaderOrAbove ? 'true' : 'false' }};
            // Sale (không phải LeaderSale) chỉ thấy một số cột nhất định
            var isSaleOnly = isSaleOrLeaderSale && !isLeaderSale && !isLeaderOrAbove && !isAdmin;
            var canLeaderEdit = {{ $canLeaderEdit ? 'true' : 'false' }};
            var canEditManagerNote = {{ $canEditManagerNote ? 'true' : 'false' }};
            var canEditLeaderFields = {{ $canEditLeaderFields ? 'true' : 'false' }};
            var showInterColumn = {{ $showInterColumn ? 'true' : 'false' }};
            var quoteRequestId = {{ $quoteRequest->id }};
            var quoteBrandId = {{ $quoteBrandId ?? 'null' }};
            var quoteBrandName = {!! json_encode($quoteRequest->brand ? $quoteRequest->brand->name : '') !!};
            var brands = {!! json_encode(is_array($brands ?? []) ? collect($brands ?? [])->pluck('name', 'id')->toArray() : ($brands ?? collect())->pluck('name', 'id')->toArray()) !!};
            var selectedInterId = {{ $quoteRequest->selected_inter_id ?? 'null' }};
            var canSelectInterQuote = {{ $canSelectInterQuote ? 'true' : 'false' }};
            var canRequestRequote = {{ $canRequestRequote ? 'true' : 'false' }};
            var canRequestConfirm = {{ $canRequestConfirm ? 'true' : 'false' }};
            var canConfirmRequest = {{ $canConfirmRequest ? 'true' : 'false' }};
            var canMarkCannotQuote = {{ $canMarkCannotQuote ? 'true' : 'false' }};
            var canMarkQuotedToSale = {{ $canMarkQuotedToSale ? 'true' : 'false' }};
            var canMarkPOReceived = {{ $canMarkPOReceived ? 'true' : 'false' }};
            var canMarkQuotedToCustomer = {{ $canMarkQuotedToCustomer ? 'true' : 'false' }};
            var canInterConfirmReceived = {{ $canInterConfirmReceived ? 'true' : 'false' }};
            var canSaleEditOriginalFields = {{ $canSaleEditOriginalFields ? 'true' : 'false' }};
            var quoteRequestStatus = {{ $quoteRequest->status->value ?? 0 }};
            var INTER_ASSIGNED = 2; // Đã phân Inter
            var GETTING_PRICE = 3; // Đang lấy giá
            var INTER_INPUT_PRICE = 10; // Inter đã nhập giá
            var INTER_HAS_PRICE = 4; // Inter đã có giá
            // Inter được edit khi ở trạng thái INTER_INPUT_PRICE hoặc các trạng thái khác (trừ khi đã confirm)
            var canInterEdit = isInter && (quoteRequestStatus === INTER_INPUT_PRICE || quoteRequestStatus === INTER_ASSIGNED || quoteRequestStatus === GETTING_PRICE);
            // Cho phép chọn inter khi LeaderSale/Admin và ở trạng thái INTER_INPUT_PRICE hoặc INTER_HAS_PRICE
            // Với LeaderSale/Admin: luôn cho phép chọn inter để xem và chọn báo giá
            var canSelectInterForSale = (isLeaderSale || isAdmin) && (quoteRequestStatus === INTER_INPUT_PRICE || quoteRequestStatus === INTER_HAS_PRICE);

            // Sắp xếp lại colNames và colModel cho manager (LeaderSale/Admin)
            var isManager = isLeaderSale || isAdmin;
            
            // Map tên cột sang label
            var colNameMap = {
                'id': '',
                'select_inter': '',
                'no': 'No',
                'detail_code': 'Mã chi tiết',
                'brand_id': 'Hãng',
                'code': 'Mã code',
                'inter_name': 'Inter',
                'sale_description': 'Mô tả Sale',
                'unit': 'Đơn vị',
                'sale_note': 'Ghi chú sale',
                'inter_description': 'Mô tả Inter',
                'origin': 'Xuất xứ',
                'unit_price': 'Đơn giá',
                'currency': 'Đơn vị tiền tệ',
                'delivery_term': 'Điều khoản giao hàng',
                'unit_weight_kg': 'Unit weight kgs',
                'total_weight_kg': 'Total weight kgs',
                'gross_weight_kg': 'Tổng cộng trọng lượng',
                'shipping_fee_per_kg': 'Phí vận chuyển cho 1kgs',
                'customs_fee': 'Phí Hải Quan',
                'other_fee': 'Phí Khác',
                'total_shipping_cost': 'Tổng chi phí vận chuyển',
                'total_cost': 'Tổng cộng chi phí',
                'unit_cost': 'Đơn giá chi phí',
                'import_tax_percent': '% Thuế nhập khẩu',
                'import_tax': 'Thuế NK',
                'price_with_tax': 'Đơn giá vào + đơn giá chi phí + THUẾ NK',
                'profit_margin_percent': 'Tỷ lệ lợi nhuận %',
                'final_unit_price': 'Unit price',
                'total_leader': 'Total',
                'delivery_time_exw': 'Delivery time EXW term',
                'delivery_time_ddp': 'Delivery time DDP term',
                'inter_note': 'Ghi chú Inter',
                'sale_manager_note': 'Ghi chú sale manager',
                'manager_note': 'Ghi chú Manager',
                'quantity': 'Số lượng',
                'total': 'Tổng cộng',
                'delivery_time': 'Thời gian giao hàng',
                'input_price_plus_cost': 'Đơn giá vào + đơn giá chi phí'
            };
            
            // Function để build colNames từ colModel
            function buildColNamesFromModel(colModel) {
                return colModel.map(function(col) {
                    return colNameMap[col.name] || '';
                });
            }

            // Function để sắp xếp lại colModel theo thứ tự yêu cầu cho Sale
            function buildColModelForSale(allCols) {
                // Tạo map các cột theo name để dễ truy cập
                // Tạo deep copy để tránh thay đổi object gốc
                var colMap = {};
                allCols.forEach(function(col) {
                    colMap[col.name] = $.extend(true, {}, col);
                });
                
                // Thứ tự yêu cầu cho Sale (theo hình ảnh)
                var saleOrder = [
                    'id',                    // hidden
                    'no',                    // 1. No
                    'detail_code',           // 2. Mã chi tiết
                    'code',                  // 3. Mã code
                    'sale_description',     // 4. Mô tả Sale
                    'inter_description',     // 5. Mô tả Inter
                    'quantity',              // 6. Số lượng
                    'unit',                  // 7. Đơn vị
                    'brand_id',              // 8. Hãng
                    'origin',                // 9. Xuất xứ
                    'unit_price',            // 10. Đơn giá
                    'total',                 // 11. Tổng cộng
                    'currency',              // 12. Đơn vị tiền tệ
                    'delivery_time',         // 13. Thời gian giao hàng
                    'sale_note',             // 14. Ghi chú Sale
                    'sale_manager_note',     // 15. Ghi chú SaleManager
                    'manager_note',          // 16. Ghi chú Manager
                    'inter_note'             // 17. Ghi chú Inter
                ];
                
                // Sắp xếp lại các cột theo thứ tự
                var sortedCols = [];
                var missingCols = [];
                
                saleOrder.forEach(function(colName) {
                    if (colMap[colName]) {
                        sortedCols.push(colMap[colName]);
                    } else {
                        // Ghi nhận cột bị thiếu
                        missingCols.push(colName);
                    }
                });
                
                // Thêm các cột còn lại (nếu có) vào cuối
                allCols.forEach(function(col) {
                    if (saleOrder.indexOf(col.name) === -1 && !col.hidden) {
                        sortedCols.push(col);
                    }
                });
                
                return sortedCols;
            }

            // Function để sắp xếp lại colModel theo thứ tự yêu cầu cho manager
            function buildColModelForManager(allCols) {
                var colMap = {};
                allCols.forEach(function(col) {
                    colMap[col.name] = $.extend(true, {}, col);
                });
                
                // Thứ tự yêu cầu cho manager (theo đúng yêu cầu)
                var managerOrder = [
                    'id',                    // hidden
                    'select_inter',          // radio
                    'no',                    // 1. No
                    'detail_code',           // 2. Mã chi tiết
                    'brand_id',              // 3. Hãng
                    'code',                  // 4. Mã code
                    'inter_name',            // 5. Inter (phân inter)
                    'sale_description',      // 6. Mô tả Sale
                    'unit',                  // 7. Đơn vị
                    'sale_note',             // 8. Ghi chú sale
                    'inter_description',     // 9. Mô tả Inter
                    'origin',                // 10. Xuất xứ
                    'unit_price',            // 11. Đơn giá
                    'currency',              // 12. Đơn vị tiền tệ
                    'delivery_term',         // 13. Điều khoản giao hàng
                    'unit_weight_kg',        // 14. Unit weight kg
                    'total_weight_kg',       // 15. Total weight kgs
                    'gross_weight_kg',       // 16. Tổng cộng trọng lượng
                    'shipping_fee_per_kg',   // 17. Phí vận chuyển cho 1 kgs
                    'customs_fee',           // 18. Phí hải quan
                    'other_fee',             // 19. Phí khác
                    'total_shipping_cost',   // 20. Tổng chi phí vận chuyển
                    'total_cost',            // 21. Tổng cộng chi phí
                    'unit_cost',             // 22. Đơn giá chi phí
                    'input_price_plus_cost',  // 23. Đơn giá vào + đơn giá chi phí
                    'import_tax_percent',    // 24. % Thuế nhập khẩu
                    'import_tax',            // 25. Thuế NK
                    'price_with_tax',        // 26. Đơn giá vào + đơn giá chi phí + thuế NK
                    'profit_margin_percent', // 27. Tỷ lệ lợi nhuận
                    'final_unit_price',      // 28. Unit price
                    'quantity',              // 29. Q'ty (Số lượng)
                    'total_leader',          // 30. Total
                    'delivery_time_exw',     // 31. Delivery time EXW term
                    'delivery_time_ddp',     // 32. Delivery time DDP term
                    'inter_note',            // 33. Ghi chú Inter
                    'sale_manager_note',     // 34. Ghi chú sale manager
                    'manager_note'           // 35. Ghi chú Manager
                ];
                
                // Sắp xếp lại các cột theo thứ tự
                var sortedCols = [];
                var missingCols = [];
                
                managerOrder.forEach(function(colName) {
                    if (colMap[colName]) {
                        sortedCols.push(colMap[colName]);
                    } else {
                        // Ghi nhận cột bị thiếu
                        missingCols.push(colName);
                    }
                });
                
                return sortedCols;
            }
            
            
            // Function để build colModel
            function buildColModel() {
                // Tạo tất cả các cột
                var allCols = [{
                        name: 'id',
                        index: 'id',
                        width: 0,
                        hidden: true,
                        key: true
                    },
                    {
                        name: 'select_inter',
                        index: 'select_inter',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return '';
                        },
                        sortable: false,
                        hidden: true
                    },
                    {
                        name: 'no',
                        index: 'no',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            if (rowObject && rowObject.row_number !== undefined) {
                                return rowObject.row_number;
                            }
                            var rowIdStr = String(options.rowId || '');
                            var match = rowIdStr.match(/\d+/);
                            return match ? match[0] : '';
                        },
                        sortable: false
                    },
                    {
                        name: 'detail_code',
                        index: 'detail_code',
                        width: 180,
                        editable: false
                    },
                    {
                        name: 'code',
                        index: 'code',
                        width: 180,
                        editable: false
                    },
                    {
                        name: 'inter_name',
                        index: 'inter_name',
                        width: 150,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            return rowObject.inter_name || '';
                        },
                        hidden: !showInterColumn || (isSaleOnly && !isManager)
                    },
                    {
                        name: 'sale_description',
                        index: 'sale_description',
                        width: 300,
                        editable: canSaleEditOriginalFields,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'inter_description',
                        index: 'inter_description',
                        width: 300,
                        editable: canInterEdit,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 3,
                            cols: 50,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'quantity',
                        index: 'quantity',
                        width: 120,
                        editable: canSaleEditOriginalFields,
                        edittype: 'text',
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có
                            if (num % 1 === 0) {
                                return num.toString();
                            }
                            var formatted = num.toFixed(2);
                            return formatted.replace(/\.0+$/, '');
                        },
                        editrules: {
                            number: true
                        }
                    },
                    {
                        name: 'unit',
                        index: 'unit',
                        width: 120,
                        editable: canSaleEditOriginalFields,
                        edittype: 'select',
                        editoptions: {
                            value: 'cái:cái;bộ:bộ;metter:metter;chai:chai;gói:gói;kilogram:kilogram;gram:gram;lít:lít;milit:milit;cuộn:cuộn;tấm:tấm;Feed:Feed;Bản:Bản;ngày:ngày;sợi:sợi;cặp:cặp;ống:ống',
                            dataInit: function(elem) {
                                $(elem).addClass('form-select');
                            }
                        }
                    },
                    {
                        name: 'brand_id',
                        index: 'brand_id',
                        width: 180,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            return quoteBrandName || rowObject.brand_name || '';
                        }
                    },
                    {
                        name: 'origin',
                        index: 'origin',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'unit_price',
                        index: 'unit_price',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        }
                    },
                    {
                        name: 'total',
                        index: 'total',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            // Ở view Sale: lấy từ total_leader, ở view khác: lấy từ total
                            var totalValue;
                            if (isSaleOnly) {
                                // Sale view: lấy từ total_leader (ưu tiên từ rowObject, nếu không có thì từ cellvalue)
                                totalValue = parseFloat(rowObject.total_leader) || parseFloat(cellvalue) || 0;
                            } else {
                                // Manager/Admin view: lấy từ total
                                totalValue = parseFloat(cellvalue) || 0;
                            }
                            
                            if (totalValue === 0) return '';
                            return totalValue % 1 === 0 ? totalValue.toString() : totalValue.toFixed(2).replace(/\.?0+$/, '');
                        },
                        hidden: isInterOnly
                    },
                    {
                        name: 'currency',
                        index: 'currency',
                        width: 120,
                        editable: canInterEdit,
                        edittype: 'text',
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'delivery_time',
                        index: 'delivery_time',
                        width: 180,
                        editable: false,
                        hidden: isInterOnly
                    },
                    {
                        name: 'sale_manager_note',
                        index: 'sale_manager_note',
                        width: 250,
                        editable: canEditManagerNote && !isAdmin,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isAdmin || isInterOnly // Sale có thể xem
                    },
                    {
                        name: 'unit_cost',
                        index: 'unit_cost',
                        width: 150,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'input_price_plus_cost',
                        index: 'input_price_plus_cost',
                        width: 200,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'import_tax_percent',
                        index: 'import_tax_percent',
                        width: 150,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'import_tax',
                        index: 'import_tax',
                        width: 120,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'price_with_tax',
                        index: 'price_with_tax',
                        width: 250,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'profit_margin_percent',
                        index: 'profit_margin_percent',
                        width: 150,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'final_unit_price',
                        index: 'final_unit_price',
                        width: 150,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'total_leader',
                        index: 'total_leader',
                        width: 150,
                        editable: false, // Không cho phép nhập, tự tính từ final_unit_price * quantity
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            // Tự động tính từ final_unit_price * quantity
                            var finalUnitPrice = parseFloat(rowObject.final_unit_price) || 0;
                            var quantity = parseFloat(rowObject.quantity) || 0;
                            var total = finalUnitPrice * quantity;
                            
                            if (total === 0) return '';
                            return total % 1 === 0 ? total.toString() : total.toFixed(2).replace(/\.?0+$/, '');
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'delivery_time_exw',
                        index: 'delivery_time_exw',
                        width: 180,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'delivery_time_ddp',
                        index: 'delivery_time_ddp',
                        width: 180,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly || isInterOnly
                    },
                    {
                        name: 'delivery_term',
                        index: 'delivery_term',
                        width: 200,
                        editable: canInterEdit,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'unit_weight_kg',
                        index: 'unit_weight_kg',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 3 chữ số)
                            if (num % 1 === 0) {
                                return num.toString();
                            }
                            var formatted = num.toFixed(3);
                            return formatted.replace(/\.0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'total_weight_kg',
                        index: 'total_weight_kg',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 3 chữ số)
                            if (num % 1 === 0) {
                                return num.toString();
                            }
                            var formatted = num.toFixed(3);
                            return formatted.replace(/\.0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'gross_weight_kg',
                        index: 'gross_weight_kg',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 3 chữ số)
                            if (num % 1 === 0) {
                                return num.toString();
                            }
                            var formatted = num.toFixed(3);
                            return formatted.replace(/\.0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'shipping_fee_per_kg',
                        index: 'shipping_fee_per_kg',
                        width: 180,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 2 chữ số)
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'customs_fee',
                        index: 'customs_fee',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 2 chữ số)
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'other_fee',
                        index: 'other_fee',
                        width: 150,
                        editable: canInterEdit,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            // Chỉ hiển thị số thập phân nếu có (tối đa 2 chữ số)
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        editoptions: {
                            size: 10,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'inter_note',
                        index: 'inter_note',
                        width: 250,
                        editable: canInterEdit || canEditLeaderFields,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: isSaleOnly
                    },
                    {
                        name: 'sale_note',
                        index: 'sale_note',
                        width: 250,
                        editable: canSaleEditOriginalFields,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'manager_note',
                        index: 'manager_note',
                        width: 250,
                        editable: canEditManagerNote && isAdmin,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: !isAdmin || isInterOnly // Sale có thể xem, chỉ Admin mới edit được
                    }
                ];
                
                // Thêm các cột tính toán cho manager (saleleader và admin)
                if (isManager) {
                    // Tổng chi phí vận chuyển
                    allCols.push({
                        name: 'total_shipping_cost',
                        index: 'total_shipping_cost',
                        width: 180,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    });
                    
                    // Tổng cộng chi phí
                    allCols.push({
                        name: 'total_cost',
                        index: 'total_cost',
                        width: 180,
                        editable: canEditLeaderFields,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                        },
                        editrules: {
                            number: true
                        },
                        hidden: isSaleOnly || isInterOnly
                    });
                }
                
                // Sắp xếp lại colModel nếu là manager hoặc Sale
                var finalColModel;
                if (isManager) {
                    finalColModel = buildColModelForManager(allCols);
                } else if (isSaleOnly) {
                    finalColModel = buildColModelForSale(allCols);
                } else {
                    finalColModel = allCols;
                }
                
                return finalColModel;
            }
            
            // Build colModel
            var colModel = buildColModel();
            
            colModel.forEach(function(col) {
                col.sortable = false;
            });
            
            // Build colNames từ colModel để đảm bảo khớp số lượng
            var colNames = buildColNamesFromModel(colModel);
            
            
            $("#details-grid").jqGrid({
                datatype: "local",
                colNames: colNames,
                colModel: colModel,
                rowNum: 50,
                rowList: [10, 20, 30, 50, 100],
                pager: '#details-pager',
                sortname: 'no',
                viewrecords: true,
                sortorder: "asc",
                caption: "",
                height: 'auto',
                autowidth: false,
                shrinkToFit: false,
                multiselect: false,
                cellEdit: canInterEdit || canLeaderEdit || canSaleEditOriginalFields,
                onSelectRow: function(rowid, status, e) {
                    // Khi click vào row, tự động mở cell đầu tiên có thể edit
                    if (status && (canInterEdit || canLeaderEdit || canSaleEditOriginalFields)) {
                        // Lấy colModel để tìm các cột có thể edit
                        var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
                        var editableCols = [];
                        
                        // Tìm tất cả các cột có thể edit và không bị ẩn
                        colModel.forEach(function(col, index) {
                            if (col.editable && !col.hidden && col.name !== 'id' && col.name !== 'no' && col.name !== 'select_inter') {
                                editableCols.push({
                                    name: col.name,
                                    index: index
                                });
                            }
                        });
                        
                        // Nếu có cột có thể edit, mở cell đầu tiên
                        if (editableCols.length > 0) {
                            var firstEditableCol = editableCols[0];
                            // Đợi một chút để đảm bảo row đã được render
                            setTimeout(function() {
                                try {
                                    $('#details-grid').jqGrid('editCell', rowid, firstEditableCol.index, true);
                                } catch(e) {
                                    console.log('Error editing cell:', e);
                                }
                            }, 200);
                        }
                    }
                },
                afterEditCell: function(rowid, cellname, value, iRow, iCol) {
                    // Đánh dấu row đã thay đổi ngay khi bắt đầu edit
                    $('#details-grid').jqGrid('setRowData', rowid, { _changed: 'true' });
                    
                    // Auto calculate total when unit_price changes (for Inter)
                    if (cellname === 'unit_price' && canInterEdit) {
                        setTimeout(function() {
                            var $input = $('#details-grid').find('input#' + rowid + '_' +
                                cellname);
                            $input.on('blur', function() {
                                var unitPrice = parseFloat($('#details-grid').jqGrid(
                                    'getCell', rowid, 'unit_price')) || 0;
                                var quantity = parseFloat($('#details-grid').jqGrid(
                                    'getCell', rowid, 'quantity')) || 0;
                                var total = unitPrice * quantity;
                                // Format số: chỉ hiển thị số thập phân khi cần
                                var formattedTotal = total % 1 === 0 ? total.toString() : total.toFixed(2).replace(/\.?0+$/, '');
                                $('#details-grid').jqGrid('setCell', rowid, 'total', formattedTotal);
                                $('#details-grid').jqGrid('setRowData', rowid, {
                                    _changed: true
                                });
                            });
                        }, 100);
                    }
                    // Auto calculate for Leader
                    if (canLeaderEdit && (cellname === 'unit_cost' || cellname ===
                            'import_tax_percent' || cellname === 'profit_margin_percent' ||
                            cellname === 'final_unit_price' || cellname === 'quantity')) {
                        setTimeout(function() {
                            var $input = $('#details-grid').find('input#' + rowid + '_' +
                                cellname);
                            
                            // Function để tính lại total_leader
                            function updateTotalLeader() {
                                if (cellname === 'final_unit_price' || cellname === 'quantity') {
                                    // Tính lại total_leader khi edit final_unit_price hoặc quantity
                                    // Lấy giá trị mới từ input field (lấy trực tiếp từ input đang edit)
                                    var currentInput = $('#details-grid').find('input#' + rowid + '_' + cellname);
                                    var newValue = parseFloat(currentInput.val()) || 0;
                                    
                                    // Lấy giá trị quantity và final_unit_price
                                    var rowData = $('#details-grid').jqGrid('getRowData', rowid);
                                    
                                    var finalUnitPrice, quantity;
                                    
                                    if (cellname === 'final_unit_price') {
                                        finalUnitPrice = newValue;
                                        // Lấy quantity từ quantity ban đầu
                                        quantity = parseFloat(rowData.quantity) || 0;
                                    } else {
                                        finalUnitPrice = parseFloat(rowData.final_unit_price) || 0;
                                        quantity = newValue;
                                    }
                                    
                                    // Total_leader = final_unit_price x quantity
                                    var total = finalUnitPrice * quantity;
                                    
                                    // Format số: chỉ hiển thị số thập phân khi cần
                                    function formatNumber(num) {
                                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                                    }
                                    
                                    // Lấy toàn bộ rowData hiện tại để không làm mất dữ liệu
                                    var currentRowData = $('#details-grid').jqGrid('getRowData', rowid);
                                    
                                    // Cập nhật các giá trị mới vào rowData hiện tại
                                    if (cellname === 'final_unit_price') {
                                        currentRowData.final_unit_price = formatNumber(finalUnitPrice);
                                    } else {
                                        currentRowData.quantity = formatNumber(quantity);
                                    }
                                    currentRowData.total_leader = formatNumber(total);
                                    currentRowData._changed = true;
                                    
                                    // Cập nhật rowData với đầy đủ thông tin
                                    $('#details-grid').jqGrid('setRowData', rowid, currentRowData);
                                    
                                    // Force refresh cell bằng cách tìm và set trực tiếp vào DOM để override formatter
                                    setTimeout(function() {
                                        var $row = $('#details-grid').find('tr#' + rowid);
                                        
                                        if ($row.length > 0) {
                                            var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
                                            var totalLeaderColIndex = -1;
                                            
                                            for (var i = 0; i < colModel.length; i++) {
                                                if (colModel[i].name === 'total_leader') {
                                                    totalLeaderColIndex = i;
                                                }
                                            }
                                            
                                            // Set total_leader cell trực tiếp
                                            if (totalLeaderColIndex >= 0) {
                                                var $totalCell = $row.find('td:eq(' + totalLeaderColIndex + ')');
                                                $totalCell.html(formatNumber(total));
                                            }
                                        }
                                    }, 50);
                                } else {
                                    calculateLeaderPrices(rowid);
                                }
                            }
                            
                            // Cập nhật ngay khi đang gõ (keyup) và khi blur
                            if (cellname === 'final_unit_price' || cellname === 'quantity') {
                                // Debounce để tránh tính toán quá nhiều lần
                                var updateTimeout;
                                $input.on('keyup input', function() {
                                    clearTimeout(updateTimeout);
                                    updateTimeout = setTimeout(function() {
                                        updateTotalLeader();
                                    }, 100);
                                });
                            }
                            $input.on('blur', function() {
                                updateTotalLeader();
                            });
                        }, 100);
                    }
                },
                afterSaveCell: function(rowid, cellname, value, iRow, iCol) {
                    $('#details-grid').jqGrid('setRowData', rowid, {
                        _changed: 'true'
                    });
                    
                    // Tính lại total_leader khi save final_unit_price hoặc quantity
                    if (canLeaderEdit && (cellname === 'final_unit_price' || cellname === 'quantity')) {
                        setTimeout(function() {
                            // Format số: chỉ hiển thị số thập phân khi cần
                            function formatNumber(num) {
                                return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                            }
                            
                            // Lấy rowData sau khi đã save để có giá trị mới nhất
                            var rowData = $('#details-grid').jqGrid('getRowData', rowid);
                            
                            var finalUnitPrice = parseFloat(rowData.final_unit_price) || 0;
                            // Lấy quantity từ quantity ban đầu
                            var quantity = parseFloat(rowData.quantity) || 0;
                            var total = finalUnitPrice * quantity;
                            
                            // Lấy toàn bộ rowData hiện tại để không làm mất dữ liệu
                            var currentRowData = $('#details-grid').jqGrid('getRowData', rowid);
                            
                            // Cập nhật total_leader vào rowData hiện tại
                            currentRowData.total_leader = formatNumber(total);
                            currentRowData._changed = true;
                            
                            // Cập nhật rowData với đầy đủ thông tin
                            $('#details-grid').jqGrid('setRowData', rowid, currentRowData);
                            
                            // Force refresh cell bằng cách tìm và set trực tiếp vào DOM
                            var $row = $('#details-grid').find('tr#' + rowid);
                            if ($row.length > 0) {
                                var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
                                var totalLeaderColIndex = -1;
                                
                                for (var i = 0; i < colModel.length; i++) {
                                    if (colModel[i].name === 'total_leader') {
                                        totalLeaderColIndex = i;
                                    }
                                }
                                
                                // Set total_leader cell trực tiếp vào DOM
                                if (totalLeaderColIndex >= 0) {
                                    var $totalCell = $row.find('td:eq(' + totalLeaderColIndex + ')');
                                    $totalCell.html(formatNumber(total));
                                }
                            }
                        }, 150);
                    }
                    
                    // Nếu là Sale edit các cột được phép, tự động copy xuống các inter khác cùng code
                    if (canSaleEditOriginalFields && (cellname === 'sale_description' || cellname === 'quantity' || cellname === 'unit' || cellname === 'sale_note')) {
                        var rowData = $('#details-grid').jqGrid('getRowData', rowid);
                        var code = rowData.code;
                        if (code) {
                            var allRowIds = $('#details-grid').jqGrid('getDataIDs');
                            var newValue = value; // Giá trị mới vừa nhập
                            
                            allRowIds.forEach(function(id) {
                                if (id !== rowid) {
                                    var otherRowData = $('#details-grid').jqGrid('getRowData', id);
                                    if (otherRowData.code === code) {
                                        // Copy giá trị xuống các row cùng code
                                        var updateData = { _changed: 'true' };
                                        updateData[cellname] = newValue;
                                        
                                        // Nếu là quantity, cần parseFloat
                                        if (cellname === 'quantity') {
                                            updateData[cellname] = parseFloat(newValue) || 0;
                                        }
                                        
                                        $('#details-grid').jqGrid('setRowData', id, updateData);
                                        // Cập nhật cell trong grid để hiển thị ngay
                                        $('#details-grid').jqGrid('setCell', id, cellname, newValue);
                                    }
                                }
                            });
                        }
                    }
                }
            });

            // Function to calculate Leader prices
            function calculateLeaderPrices(rowid) {
                // Format số: chỉ hiển thị số thập phân khi cần
                function formatNumber(num) {
                    return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                }
                
                var rowData = $('#details-grid').jqGrid('getRowData', rowid);
                var unitPrice = parseFloat(rowData.unit_price) || 0;
                var unitCost = parseFloat(rowData.unit_cost) || 0;
                var inputPricePlusCost = unitPrice + unitCost;

                var importTaxPercent = parseFloat(rowData.import_tax_percent) || 0;
                var importTax = (inputPricePlusCost * importTaxPercent) / 100;
                var priceWithTax = inputPricePlusCost + importTax;

                var profitMarginPercent = parseFloat(rowData.profit_margin_percent) || 0;
                var finalUnitPrice = priceWithTax * (1 + profitMarginPercent / 100);

                // Lấy quantity từ số lượng sale nhập vào ban đầu
                var quantity = parseFloat(rowData.quantity) || 0;
                // Total tự tính = final_unit_price x quantity
                var total = finalUnitPrice * quantity;

                $('#details-grid').jqGrid('setRowData', rowid, {
                    input_price_plus_cost: formatNumber(inputPricePlusCost),
                    import_tax: formatNumber(importTax),
                    price_with_tax: formatNumber(priceWithTax),
                    final_unit_price: formatNumber(finalUnitPrice),
                    total_leader: formatNumber(total),
                    _changed: true
                });
            }

            @if ($quoteRequest->details->count() > 0)
                @php
                    // Với Sale: chỉ hiển thị 1 detail cho mỗi code, không phân biệt inter
                    // Với LeaderSale/Admin: hiển thị tất cả
                    $isSaleOnly = $isSaleOrLeaderSale && !$isLeaderSale && !$isLeaderOrAbove && !$isAdmin;
                    
                    if ($isSaleOnly) {
                        // Sale: group theo code, chỉ lấy 1 detail cho mỗi code
                        // Ưu tiên detail của selected_inter_id nếu có, nếu không thì lấy detail đầu tiên
                        $groupedByCode = $quoteRequest->details->groupBy('code');
                        $sortedDetails = collect();
                        
                        foreach ($groupedByCode as $code => $details) {
                            // Tìm detail của selected_inter_id trước
                            $selectedDetail = $details->firstWhere('inter_id', $quoteRequest->selected_inter_id);
                            if ($selectedDetail) {
                                $sortedDetails->push($selectedDetail);
                            } else {
                                // Nếu không có selected_inter_id, lấy detail đầu tiên (nhưng bỏ trống data của inter)
                                $sortedDetails->push($details->first());
                            }
                        }
                    } else {
                        // LeaderSale/Admin thấy tất cả, sắp xếp selected lên đầu
                        $selectedInterDetails = $quoteRequest->details->filter(function($detail) use ($quoteRequest) {
                            return $detail->inter_id == $quoteRequest->selected_inter_id;
                        });
                        $otherDetails = $quoteRequest->details->filter(function($detail) use ($quoteRequest) {
                            return $detail->inter_id != $quoteRequest->selected_inter_id;
                        });
                        $sortedDetails = $selectedInterDetails->concat($otherDetails);
                    }
                @endphp
                @foreach ($sortedDetails as $index => $detail)
                    @php
                        $isSelectedInter = $detail->inter_id == $quoteRequest->selected_inter_id;
                        // Với Sale: chỉ hiển thị data của inter nếu đã có selected_inter_id
                        $showInterData = !$isSaleOnly || ($isSaleOnly && $quoteRequest->selected_inter_id && $detail->inter_id == $quoteRequest->selected_inter_id);
                        
                        // Với Sale: nếu detail của inter không có delivery_time_ddp, lấy từ detail gốc (inter_id = null) có cùng code
                        // Cột "Thời gian giao hàng" hiển thị giá trị từ delivery_time_ddp
                        $deliveryTime = '';
                        if ($isSaleOnly && $detail->inter_id && $detail->code) {
                            // Ưu tiên lấy từ detail của inter
                            $deliveryTime = $detail->delivery_time_ddp ?? '';
                            // Nếu không có, lấy từ detail gốc
                            if (empty($deliveryTime)) {
                                $originalDetail = $quoteRequest->details->firstWhere(function($d) use ($detail) {
                                    return $d->code === $detail->code && is_null($d->inter_id);
                                });
                                if ($originalDetail && $originalDetail->delivery_time_ddp) {
                                    $deliveryTime = $originalDetail->delivery_time_ddp;
                                }
                            }
                        } else {
                            // Với role khác, lấy từ delivery_time như cũ
                            $deliveryTime = $detail->delivery_time ?? '';
                        }
                    @endphp
                    var rowId = 'row_{{ $index + 1 }}';
                    @if($showInterData)
                        // Với Sale: lấy giá ban đầu mà Manager nhập từ final_unit_price, nếu chưa có thì để trống
                        // Với Manager/Admin: lấy giá từ Inter
                        @if($isSaleOnly)
                            // Sale view: lấy từ final_unit_price (giá ban đầu mà Manager nhập)
                            var unitPrice = {{ $detail->final_unit_price ?? 0 }};
                        @else
                            // Manager/Admin view: lấy giá từ Inter
                            var unitPrice = {{ $detail->unit_price ?? 0 }};
                        @endif
                        var origin = {!! json_encode($detail->origin ?? '') !!};
                        var interDescription = {!! json_encode($detail->inter_description ?? '') !!};
                        var currency = {!! json_encode($detail->currency ?? '') !!};
                        var deliveryTime = {!! json_encode($deliveryTime) !!};
                        var deliveryTerm = {!! json_encode($detail->delivery_term ?? '') !!};
                        var unitWeightKg = {{ $detail->unit_weight_kg ?? 0 }};
                        var totalWeightKg = {{ $detail->total_weight_kg ?? 0 }};
                        var grossWeightKg = {{ $detail->gross_weight_kg ?? 0 }};
                        var shippingFeePerKg = {{ $detail->shipping_fee_per_kg ?? 0 }};
                        var customsFee = {{ $detail->customs_fee ?? 0 }};
                        var otherFee = {{ $detail->other_fee ?? 0 }};
                    @else
                        var unitPrice = 0;
                        var origin = '';
                        var interDescription = '';
                        var currency = '';
                        var deliveryTime = '';
                        var deliveryTerm = '';
                        var unitWeightKg = 0;
                        var totalWeightKg = 0;
                        var grossWeightKg = 0;
                        var shippingFeePerKg = 0;
                        var customsFee = 0;
                        var otherFee = 0;
                    @endif
                    var unitCost = {{ $detail->unit_cost ?? 0 }};
                    // Lấy các giá trị từ database, không tự động tính
                    var inputPricePlusCost = {{ $detail->input_price_plus_cost ?? 0 }};
                    var importTaxPercent = {{ $detail->import_tax_percent ?? 0 }};
                    var importTax = {{ $detail->import_tax ?? 0 }};
                    var priceWithTax = {{ $detail->price_with_tax ?? 0 }};
                    var profitMarginPercent = {{ $detail->profit_margin_percent ?? 0 }};
                    // Lấy final_unit_price từ database
                    var finalUnitPrice = {{ $detail->final_unit_price ?? 0 }};
                    var quantity = {{ $detail->quantity ?? 0 }};
                    // Lấy total_leader từ database
                    var totalLeader = {{ $detail->total_leader ?? 0 }};
                    var totalShippingCost = {{ $detail->total_shipping_cost ?? 0 }};
                    var totalCost = {{ $detail->total_cost ?? 0 }};
                    var total = {{ $detail->total ?? 0 }};
                    // Ở view Sale: total lấy từ total_leader, ở view khác: lấy từ total
                    var totalForDisplay = isSaleOnly ? totalLeader : total;
                    
                    // Format số: chỉ hiển thị số thập phân khi cần
                    function formatNumber(num) {
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }

                    var rowData = {
                        id: {{ $detail->id }},
                        row_number: {{ $index + 1 }},
                        detail_code: {!! json_encode($detail->detail_code ?? '') !!},
                        code: {!! json_encode($detail->code ?? '') !!},
                        inter_name: {!! json_encode($detail->inter ? ($detail->inter->code ?? '') . ' - ' . ($detail->inter->fullname ?? '') : '') !!},
                        sale_description: {!! json_encode($detail->sale_description ?? '') !!},
                        inter_description: interDescription,
                        quantity: quantity,
                        unit: {!! json_encode($detail->unit ?? '') !!},
                        brand_id: quoteBrandId || {!! json_encode($detail->brand_id ?? '') !!},
                        brand_name: quoteBrandName || {!! json_encode($detail->brand ? $detail->brand->name : '') !!},
                        origin: origin,
                        unit_price: unitPrice > 0 ? formatNumber(unitPrice) : '',
                        unit_cost: unitCost > 0 ? formatNumber(unitCost) : '',
                        input_price_plus_cost: inputPricePlusCost > 0 ? formatNumber(inputPricePlusCost) : '',
                        import_tax_percent: importTaxPercent,
                        import_tax: importTax > 0 ? formatNumber(importTax) : '',
                        price_with_tax: priceWithTax > 0 ? formatNumber(priceWithTax) : '',
                        profit_margin_percent: profitMarginPercent,
                        final_unit_price: finalUnitPrice > 0 ? formatNumber(finalUnitPrice) : '',
                        // Ở view Sale: total lấy từ total_leader, ở view khác: lấy từ total
                        total: totalForDisplay > 0 ? formatNumber(totalForDisplay) : '',
                        total_leader: totalLeader > 0 ? formatNumber(totalLeader) : '', // Luôn set total_leader vào rowData để formatter có thể lấy
                        currency: currency,
                        delivery_time: deliveryTime,
                        delivery_time_exw: {!! json_encode($detail->delivery_time_exw ?? '') !!},
                        delivery_time_ddp: {!! json_encode($detail->delivery_time_ddp ?? '') !!},
                        delivery_term: deliveryTerm,
                        unit_weight_kg: unitWeightKg,
                        total_weight_kg: totalWeightKg,
                        gross_weight_kg: grossWeightKg,
                        shipping_fee_per_kg: shippingFeePerKg,
                        total_shipping_cost: totalShippingCost > 0 ? formatNumber(totalShippingCost) : '',
                        customs_fee: customsFee,
                        other_fee: otherFee,
                        total_cost: totalCost > 0 ? formatNumber(totalCost) : '',
                        sale_note: {!! json_encode($detail->sale_note ?? '') !!},
                        sale_manager_note: {!! json_encode($detail->sale_manager_note ?? '') !!},
                        inter_note: {!! json_encode($detail->inter_note ?? '') !!},
                        manager_note: {!! json_encode($detail->manager_note ?? '') !!},
                        _changed: false,
                        inter_id: {{ $detail->inter_id ?? 'null' }}
                    };
                    $("#details-grid").jqGrid('addRowData', rowId, rowData);
                    // Highlight row của selected inter và disable các inter khác
                    var applyStyle = function() {
                        var $row = $('#details-grid').find('tr[id="' + rowId + '"]');
                        if ($row.length === 0) return false;
                        
                        if (rowData.inter_id == selectedInterId && selectedInterId) {
                            $row.addClass('selected-inter-row');
                            $row.find('td').each(function() {
                                var $cell = $(this);
                                var existingStyle = $cell.attr('style') || '';
                                existingStyle = existingStyle.replace(/background-color[^;]*;?/gi, '');
                                $cell.attr('style', existingStyle + ' background-color: #dff0d8 !important;');
                            });
                            return true;
                        } else if (selectedInterId && rowData.inter_id != selectedInterId) {
                            $row.addClass('unselected-inter-row');
                            var existingStyle = $row.attr('style') || '';
                            existingStyle = existingStyle.replace(/opacity[^;]*;?/gi, '');
                            $row.attr('style', existingStyle + ' opacity: 0.7 !important;');
                            $row.find('td').each(function() {
                                var $cell = $(this);
                                $cell.css('pointer-events', 'none');
                                $row.find('input, textarea, select').prop('disabled', true).css('cursor', 'not-allowed');
                            });
                            return true;
                        }
                        return false;
                    };
                    
                    // Thử apply ngay lập tức
                    if (!applyStyle()) {
                        // Nếu chưa có row, đợi một chút rồi thử lại
                        setTimeout(function() {
                            applyStyle();
                            // Thử lại sau 100ms nữa để đảm bảo
                            setTimeout(applyStyle, 100);
                        }, 100);
                    }
                @endforeach
                
                // Cập nhật lại số thứ tự cho tất cả rows sau khi đã add xong
                setTimeout(function() {
                    var allRowIds = $('#details-grid').jqGrid('getDataIDs');
                    allRowIds.forEach(function(rowId, index) {
                        var rowData = $('#details-grid').jqGrid('getRowData', rowId);
                        if (rowData) {
                            rowData.row_number = index + 1;
                            $('#details-grid').jqGrid('setRowData', rowId, rowData);
                        }
                    });
                }, 200);
            @endif

            // Handle save button for inter
            if (isInter) {
                $('#btn-save-inter-details').on('click', function() {
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('Đang lưu...');

                    var details = [];
                    var rowIds = $('#details-grid').jqGrid('getDataIDs');
                    var hasChanges = false;

                    rowIds.forEach(function(rowId) {
                        var rowData = $('#details-grid').jqGrid('getRowData', rowId);
                        var hasData = rowData.inter_description ||
                            parseFloat(rowData.quantity) > 0 ||
                            rowData.unit ||
                            rowData.origin ||
                            parseFloat(rowData.unit_price) > 0 ||
                            rowData.currency;

                        if (rowData._changed === 'true' || rowData._changed === true || hasData) {
                            hasChanges = true;
                            details.push({
                                id: rowData.id || null,
                                detail_code: rowData.detail_code || '',
                                code: rowData.code || '',
                                inter_description: rowData.inter_description || '',
                                quantity: parseFloat(rowData.quantity) || 0,
                                unit: rowData.unit || '',
                                brand_id: quoteBrandId || rowData.brand_id || null,
                                origin: rowData.origin || '',
                                unit_price: parseFloat(rowData.unit_price) || 0,
                                total: parseFloat(rowData.total) || 0,
                                currency: rowData.currency || '',
                                delivery_time: rowData.delivery_time || '',
                                delivery_term: rowData.delivery_term || '',
                                unit_weight_kg: parseFloat(rowData.unit_weight_kg) || 0,
                                total_weight_kg: parseFloat(rowData.total_weight_kg) || 0,
                                gross_weight_kg: parseFloat(rowData.gross_weight_kg) || 0,
                                shipping_fee_per_kg: parseFloat(rowData.shipping_fee_per_kg) || 0,
                                customs_fee: parseFloat(rowData.customs_fee) || 0,
                                other_fee: parseFloat(rowData.other_fee) || 0,
                                inter_note: rowData.inter_note || ''
                            });
                        }
                    });

                    if (!hasChanges || details.length === 0) {
                        msgWarning('Không có thay đổi nào để lưu');
                        $btn.prop('disabled', false).html('Lưu (Ctrl+S)');
                        return;
                    }

                    $.ajax({
                        url: '{{ route('cms.quote_request.update-inter-details', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: token,
                            details: details
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Lưu thành công');
                                rowIds.forEach(function(rowId) {
                                    $('#details-grid').jqGrid('setRowData', rowId, {
                                        _changed: false
                                    });
                                });
                                setTimeout(function() {
                                    location.reload();
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể lưu dữ liệu');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi lưu dữ liệu';
                            if (xhr.responseJSON && xhr.responseJSON.message) { 
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                        },
                        complete: function() {
                            $btn.prop('disabled', false).html('Lưu (Ctrl+S)');
                        }
                    });
                });
            }

            // Handle mark inter input price button
            $('#btn-mark-inter-input-price').on('click', function() {
                if (!confirm('Bạn có chắc chắn muốn đánh dấu Inter đã nhập giá?')) {
                    return;
                }
                var $btn = $(this);
                $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');

                $.ajax({
                    url: '{{ route('cms.quote_request.mark-inter-input-price', $quoteRequest->id) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess('Đã chuyển trạng thái thành Inter đã nhập giá');
                            location.reload();
                        } else {
                            msgError(response.message || 'Không thể chuyển trạng thái');
                            $btn.prop('disabled', false).html(
                                '<i class="ti ti-check"></i> INTER ĐÃ NHẬP GIÁ');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Lỗi khi chuyển trạng thái';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                        $btn.prop('disabled', false).html(
                            '<i class="ti ti-check"></i> INTER ĐÃ NHẬP GIÁ');
                    }
                });
            });

            // Handle mark inter has price button
            $('#btn-mark-inter-has-price').on('click', function() {
                if (!confirm('Bạn có chắc chắn muốn chuyển trạng thái thành Inter đã có giá?')) {
                    return;
                }
                var $btn = $(this);
                $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');

                $.ajax({
                    url: '{{ route('cms.quote_request.mark-inter-has-price', $quoteRequest->id) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess('Đã chuyển trạng thái thành Inter đã có giá');
                            location.reload();
                        } else {
                            msgError(response.message || 'Không thể chuyển trạng thái');
                            $btn.prop('disabled', false).html(
                                '<i class="ti ti-check"></i> INTER ĐÃ CÓ GIÁ');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Lỗi khi chuyển trạng thái';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                        $btn.prop('disabled', false).html(
                            '<i class="ti ti-check"></i> INTER ĐÃ CÓ GIÁ');
                    }
                });
            });

            // Handle inter mark has price button (cho Inter)
            $('#btn-inter-mark-has-price').on('click', function() {
                if (!confirm('Bạn có chắc chắn muốn chuyển trạng thái thành Inter đã có giá?')) {
                    return;
                }
                var $btn = $(this);
                $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');
                
                $.ajax({
                    url: '{{ route('cms.quote_request.mark-inter-has-price', $quoteRequest->id) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            msgSuccess(response.message || 'Đã chuyển trạng thái thành Inter đã có giá');
                            setTimeout(function() {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    location.reload();
                                }
                            }, 1000);
                        } else {
                            msgError(response.message || 'Không thể chuyển trạng thái');
                            $btn.prop('disabled', false).html('<i class="ti ti-check"></i> INTER ĐÃ CÓ GIÁ');
                        }
                    },
                    error: function(xhr) {
                        var message = 'Lỗi khi chuyển trạng thái';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        msgError(message);
                        $btn.prop('disabled', false).html('<i class="ti ti-check"></i> INTER ĐÃ CÓ GIÁ');
                    }
                });
            });

            // Handle save leader details button
            if (canLeaderEdit || canSaleEditOriginalFields) {
                $('#btn-save-leader-details').on('click', function() {
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang lưu...');

                    var details = [];
                    var rowIds = $('#details-grid').jqGrid('getDataIDs');

                    rowIds.forEach(function(rowId) {
                        var rowData = $('#details-grid').jqGrid('getRowData', rowId);
                        // Kiểm tra _changed với nhiều cách để đảm bảo bắt được mọi trường hợp
                        var isChanged = rowData._changed === 'true' || rowData._changed === true || rowData._changed === '1' || rowData._changed === 1;
                        
                        if (isChanged) {
                            var detailData = {
                                id: rowData.id
                            };
                            
                            // Nếu là Sale edit các cột ban đầu (chỉ được sửa: sale_description, quantity, unit, sale_note)
                            if (canSaleEditOriginalFields) {
                                // Luôn gửi tất cả các giá trị, kể cả empty string
                                detailData.sale_description = rowData.sale_description !== undefined ? rowData.sale_description : '';
                                detailData.quantity = rowData.quantity !== undefined && rowData.quantity !== '' ? parseFloat(rowData.quantity) : 0;
                                detailData.unit = rowData.unit !== undefined ? rowData.unit : '';
                                detailData.sale_note = rowData.sale_note !== undefined ? rowData.sale_note : '';
                                detailData.code = rowData.code || ''; // Dùng để tìm các detail cùng code
                            } else {
                                // Nếu là Leader edit các cột của Leader
                                detailData.unit_cost = parseFloat(rowData.unit_cost) || 0;
                                detailData.input_price_plus_cost = parseFloat(rowData.input_price_plus_cost) || 0;
                                detailData.import_tax_percent = parseFloat(rowData.import_tax_percent) || 0;
                                detailData.import_tax = parseFloat(rowData.import_tax) || 0;
                                detailData.price_with_tax = parseFloat(rowData.price_with_tax) || 0;
                                detailData.profit_margin_percent = parseFloat(rowData.profit_margin_percent) || 0;
                                detailData.final_unit_price = parseFloat(rowData.final_unit_price) || 0;
                                detailData.total_leader = parseFloat(rowData.total_leader) || 0;
                                detailData.total_shipping_cost = parseFloat(rowData.total_shipping_cost) || 0;
                                detailData.total_cost = parseFloat(rowData.total_cost) || 0;
                                detailData.delivery_time_exw = rowData.delivery_time_exw || '';
                                detailData.delivery_time_ddp = rowData.delivery_time_ddp || '';
                                detailData.inter_note = rowData.inter_note || '';
                                detailData.sale_manager_note = rowData.sale_manager_note || '';
                                detailData.manager_note = rowData.manager_note || '';
                            }
                            
                            details.push(detailData);
                        }
                    });

                    // Nếu không có row nào được đánh dấu _changed nhưng là Sale edit, thử lấy tất cả các row
                    if (details.length === 0 && canSaleEditOriginalFields) {
                        rowIds.forEach(function(rowId) {
                            var rowData = $('#details-grid').jqGrid('getRowData', rowId);
                            var detailData = {
                                id: rowData.id,
                                sale_description: rowData.sale_description || '',
                                quantity: parseFloat(rowData.quantity) || 0,
                                unit: rowData.unit || '',
                                sale_note: rowData.sale_note || '',
                                code: rowData.code || ''
                            };
                            details.push(detailData);
                        });
                    }

                    // Nếu không có row nào được đánh dấu _changed nhưng là Manager edit (có thể edit manager note), thử lấy tất cả các row
                    if (details.length === 0 && canEditManagerNote && !canSaleEditOriginalFields) {
                        rowIds.forEach(function(rowId) {
                            var rowData = $('#details-grid').jqGrid('getRowData', rowId);
                            var detailData = {
                                id: rowData.id
                            };
                            
                            // Lấy các trường mà manager có thể edit
                            if (isAdmin) {
                                detailData.manager_note = rowData.manager_note || '';
                            } else {
                                detailData.sale_manager_note = rowData.sale_manager_note || '';
                            }
                            
                            // Nếu có canLeaderEdit, cũng lấy các trường leader
                            if (canLeaderEdit) {
                                detailData.unit_cost = parseFloat(rowData.unit_cost) || 0;
                                detailData.input_price_plus_cost = parseFloat(rowData.input_price_plus_cost) || 0;
                                detailData.import_tax_percent = parseFloat(rowData.import_tax_percent) || 0;
                                detailData.import_tax = parseFloat(rowData.import_tax) || 0;
                                detailData.price_with_tax = parseFloat(rowData.price_with_tax) || 0;
                                detailData.profit_margin_percent = parseFloat(rowData.profit_margin_percent) || 0;
                                detailData.final_unit_price = parseFloat(rowData.final_unit_price) || 0;
                                detailData.total_leader = parseFloat(rowData.total_leader) || 0;
                                detailData.total_shipping_cost = parseFloat(rowData.total_shipping_cost) || 0;
                                detailData.total_cost = parseFloat(rowData.total_cost) || 0;
                                detailData.delivery_time_exw = rowData.delivery_time_exw || '';
                                detailData.delivery_time_ddp = rowData.delivery_time_ddp || '';
                                detailData.inter_note = rowData.inter_note || '';
                            }
                            
                            details.push(detailData);
                        });
                    }

                    if (details.length === 0) {
                        msgWarning('Không có thay đổi nào để lưu');
                        $btn.prop('disabled', false).html(
                        '<i class="ti ti-device-floppy"></i> Lưu báo giá');
                        return;
                    }

                    $.ajax({
                        url: '{{ route('cms.quote_request.update-leader-details', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            details: details
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Lưu thành công');
                                rowIds.forEach(function(rowId) {
                                    $('#details-grid').jqGrid('setRowData', rowId, {
                                        _changed: false
                                    });
                                });
                                setTimeout(function() {
                                    location.reload();
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể lưu dữ liệu');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi lưu dữ liệu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                        },
                        complete: function() {
                            $btn.prop('disabled', false).html(
                                '<i class="ti ti-device-floppy"></i> Lưu báo giá');
                        }
                    });
                });
            }

            // Handle select inter quote via dropdown (khi ở trạng thái INTER_INPUT_PRICE hoặc INTER_HAS_PRICE)
            if (canSelectInterForSale) {
                $('#select-inter-quote-dropdown').on('change', function() {
                    var $dropdown = $(this);
                    var interId = $dropdown.val();
                    
                    if (!interId) {
                        return;
                    }
                    
                    // Disable dropdown và hiển thị loading
                    $dropdown.prop('disabled', true);
                    var originalValue = selectedInterId || '';
                    
                    // Gọi API ngay lập tức
                    $.ajax({
                        url: '{{ route('cms.quote_request.select-inter-quote', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            inter_id: interId
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã chọn báo giá');
                                
                                // Update UI ngay lập tức
                                selectedInterId = interId;
                                
                                // Xóa highlight cũ và reset opacity của tất cả rows
                                var allRowIds = $('#details-grid').jqGrid('getDataIDs');
                                allRowIds.forEach(function(id, index) {
                                    var $row = $('#details-grid').find('tr[id="' + id + '"]');
                                    if ($row.length === 0) return;
                                    
                                    var rowData = $('#details-grid').jqGrid('getRowData', id);
                                    
                                    // Cập nhật số thứ tự
                                    rowData.row_number = index + 1;
                                    $('#details-grid').jqGrid('setRowData', id, rowData);
                                    
                                    // Xóa class cũ
                                    $row.removeClass('selected-inter-row unselected-inter-row');
                                    
                                    if (rowData.inter_id == interId) {
                                        // Highlight row được chọn
                                        $row.addClass('selected-inter-row');
                                        $row.find('td').each(function() {
                                            var $cell = $(this);
                                            $cell.css({
                                                'background-color': '#dff0d8',
                                                'font-weight': 'bold'
                                            });
                                        });
                                        $row.css('opacity', '1');
                                        $row.find('td').css('pointer-events', 'auto');
                                        $row.find('input, textarea, select').prop('disabled', false).css('cursor', '');
                                    } else {
                                        // Làm mờ các row khác
                                        $row.addClass('unselected-inter-row');
                                        $row.css('opacity', '0.7');
                                        $row.find('td').each(function() {
                                            var $cell = $(this);
                                            $cell.css('pointer-events', 'none');
                                            $cell.find('input, textarea, select').prop('disabled', true).css('cursor', 'not-allowed');
                                        });
                                    }
                                });
                                
                                // Reload page để cập nhật đầy đủ
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 500);
                            } else {
                                msgError(response.message || 'Không thể chọn báo giá');
                                // Reset dropdown nếu lỗi
                                $dropdown.val(originalValue);
                                $dropdown.prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            var message = 'Có lỗi xảy ra khi chọn báo giá';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            // Reset dropdown nếu lỗi
                            $dropdown.val(originalValue);
                            $dropdown.prop('disabled', false);
                        }
                    });
                });
            }

            // Handle select inter quote
            if (canSelectInterQuote) {
                $('.select-inter-quote').on('click', function() {
                    var interId = $(this).data('inter-id');
                    var interName = $(this).text().trim();
                    
                    if (!confirm('Bạn có chắc chắn muốn chọn báo giá của ' + interName + '?')) {
                        return;
                    }
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.select-inter-quote', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            inter_id: interId
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã chọn báo giá');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể chọn báo giá');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi chọn báo giá';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                        }
                    });
                });
            }

            // Handle request requote
            if (canRequestRequote) {
                // Nút ở footer để mở form
                $('#btn-request-requote').on('click', function() {
                    if ($('#form-request-requote').is(':hidden')) {
                        $('#form-request-requote').slideDown();
                        return;
                    }
                });

                // Nút "Gửi" trong form
                $('#btn-submit-requote').on('click', function() {
                    var message = $('#requote-request-message').val();
                    
                    if (!message || message.trim() === '') {
                        msgWarning('Vui lòng nhập nội dung yêu cầu báo giá lại');
                        return;
                    }
                    
                    if (!confirm('Bạn có chắc chắn muốn gửi yêu cầu báo giá lại?')) {
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang gửi...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.request-requote', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            message: message
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã gửi yêu cầu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể gửi yêu cầu');
                                $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi gửi yêu cầu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                        }
                    });
                });
            }

            // Handle request confirm
            if (canRequestConfirm) {
                $('#btn-request-confirm').on('click', function() {
                    var message = $('#confirm-request-message').val();
                    
                    if (!message || message.trim() === '') {
                        msgWarning('Vui lòng nhập nội dung yêu cầu confirm');
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang gửi...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.request-confirm', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            message: message
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã gửi yêu cầu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể gửi yêu cầu');
                                $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi yêu cầu")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi gửi yêu cầu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi yêu cầu")');
                        }
                    });
                });
            }

            // Handle confirm request (Sale/LeaderSale trả lời cho từng Inter)
            if (canConfirmRequest) {
                // Hiển thị preview file khi chọn file
                $(document).on('change', '.confirm-files', function() {
                    var $input = $(this);
                    var $form = $input.closest('.form-confirm-request');
                    var files = this.files;
                    var $previewContainer = $form.find('.file-preview-container');
                    
                    // Xóa preview cũ
                    $previewContainer.empty().hide();
                    
                    if (files.length > 0) {
                        $previewContainer.show();
                        
                        // Tạo preview cho từng file
                        for (var i = 0; i < files.length; i++) {
                            var file = files[i];
                            var $filePreview = $('<div class="file-preview-item d-inline-block me-2 mb-2 position-relative" style="border:1px solid #ddd;border-radius:4px;padding:4px;background:#f8f9fa;"></div>');
                            
                            // Kiểm tra loại file
                            if (file.type.startsWith('image/')) {
                                // Preview ảnh
                                (function(fileIndex, previewElement) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        var $img = $('<img src="' + e.target.result + '" style="max-width:100px;max-height:100px;border-radius:4px;display:block;">');
                                        previewElement.prepend($img);
                                    };
                                    reader.readAsDataURL(file);
                                })(i, $filePreview);
                                
                                // Tên file
                                var $fileName = $('<div class="small text-muted mt-1" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + file.name + '</div>');
                                $filePreview.append($fileName);
                                
                                // Nút xóa
                                var $removeBtn = $('<button type="button" class="btn-remove-file position-absolute" style="top:-8px;right:-8px;background:#dc3545;color:white;border:none;border-radius:50%;width:20px;height:20px;font-size:12px;cursor:pointer;line-height:1;">×</button>');
                                $removeBtn.data('file-index', i);
                                $filePreview.append($removeBtn);
                                
                            } else {
                                // Preview file khác (PDF, DOC, v.v.)
                                var iconClass = 'ti-file';
                                if (file.type.includes('pdf')) {
                                    iconClass = 'ti-file-type-pdf';
                                } else if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
                                    iconClass = 'ti-file-type-doc';
                                } else if (file.type.includes('excel') || file.name.endsWith('.xls') || file.name.endsWith('.xlsx')) {
                                    iconClass = 'ti-file-type-xls';
                                }
                                
                                var $icon = $('<div class="text-center mb-1"><i class="ti ' + iconClass + '" style="font-size:32px;color:#6c757d;"></i></div>');
                                $filePreview.append($icon);
                                
                                // Tên file
                                var $fileName = $('<div class="small text-muted" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + file.name + '</div>');
                                $filePreview.append($fileName);
                                
                                // Nút xóa
                                var $removeBtn = $('<button type="button" class="btn-remove-file position-absolute" style="top:-8px;right:-8px;background:#dc3545;color:white;border:none;border-radius:50%;width:20px;height:20px;font-size:12px;cursor:pointer;line-height:1;">×</button>');
                                $removeBtn.data('file-index', i);
                                $filePreview.append($removeBtn);
                            }
                            
                            $previewContainer.append($filePreview);
                        }
                        
                        // Xử lý nút xóa file (sử dụng event delegation để tránh vấn đề với dynamic elements)
                        $previewContainer.off('click', '.btn-remove-file').on('click', '.btn-remove-file', function() {
                            var $btn = $(this);
                            var fileIndex = parseInt($btn.data('file-index'));
                            var dt = new DataTransfer();
                            var files = $input[0].files;
                            
                            // Xóa file khỏi DataTransfer
                            for (var j = 0; j < files.length; j++) {
                                if (j !== fileIndex) {
                                    dt.items.add(files[j]);
                                }
                            }
                            
                            // Cập nhật file input
                            $input[0].files = dt.files;
                            
                            // Trigger change để cập nhật lại preview
                            $input.trigger('change');
                        });
                    }
                });

                $('.btn-confirm-request').on('click', function() {
                    var $btn = $(this);
                    var interId = $btn.data('inter-id');
                    var $form = $btn.closest('.form-confirm-request');
                    var message = $form.find('.confirm-response-message').val();
                    var filesInput = $form.find('.confirm-files')[0];

                    if (!interId) {
                        msgWarning('Không xác định được Inter cần confirm');
                        return;
                    }

                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');

                    var formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('inter_id', interId);
                    formData.append('message', message || '');

                    if (filesInput && filesInput.files && filesInput.files.length > 0) {
                        for (var i = 0; i < filesInput.files.length; i++) {
                            formData.append('files[]', filesInput.files[i]);
                        }
                    }

                    $.ajax({
                        url: '{{ route('cms.quote_request.confirm-request', $quoteRequest->id) }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã confirm');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể confirm');
                                $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi confirm';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                        }
                    });
                });
            }

            // Handle inter confirm received
            if (canInterConfirmReceived) {
                // Xử lý nút "Xác nhận đã nhận"
                $('#btn-inter-confirm-received').on('click', function() {
                    var $btn = $(this);
                    $btn.prop('disabled', true);
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.inter-confirm-received', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            confirmed: 1
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã xử lý');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể xử lý');
                                $btn.prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi xử lý';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false);
                        }
                    });
                });

                // Xử lý nút "Yêu cầu confirm lại" - hiển thị form trong chat messages
                $('#btn-inter-request-confirm-again').on('click', function() {
                    $('#form-inter-request-confirm-again').slideDown();
                    $(this).hide();
                    // Scroll đến form
                    $('html, body').animate({
                        scrollTop: $('#form-inter-request-confirm-again').offset().top - 100
                    }, 300);
                });

                // Hiển thị preview file khi chọn file (giống form confirm của Sale/Admin)
                $(document).on('change', '.inter-request-confirm-again-files', function() {
                    var $input = $(this);
                    var files = this.files;
                    var $previewContainer = $input.closest('form').find('.file-preview-container-inter');
                    
                    // Xóa preview cũ
                    $previewContainer.empty().hide();
                    
                    if (files.length > 0) {
                        $previewContainer.show();
                        
                        // Tạo preview cho từng file
                        for (var i = 0; i < files.length; i++) {
                            var file = files[i];
                            var $filePreview = $('<div class="file-preview-item d-inline-block me-2 mb-2 position-relative" style="border:1px solid #ddd;border-radius:4px;padding:4px;background:#f8f9fa;"></div>');
                            
                            // Kiểm tra loại file
                            if (file.type.startsWith('image/')) {
                                // Preview ảnh
                                (function(fileIndex, previewElement) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        var $img = $('<img src="' + e.target.result + '" style="max-width:100px;max-height:100px;border-radius:4px;display:block;">');
                                        previewElement.prepend($img);
                                    };
                                    reader.readAsDataURL(file);
                                })(i, $filePreview);
                                
                                // Tên file
                                var $fileName = $('<div class="small text-muted mt-1" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + file.name + '</div>');
                                $filePreview.append($fileName);
                                
                                // Nút xóa
                                var $removeBtn = $('<button type="button" class="btn-remove-file position-absolute" style="top:-8px;right:-8px;background:#dc3545;color:white;border:none;border-radius:50%;width:20px;height:20px;font-size:12px;cursor:pointer;line-height:1;">×</button>');
                                $removeBtn.data('file-index', i);
                                $filePreview.append($removeBtn);
                                
                            } else {
                                // Preview file khác (PDF, DOC, v.v.)
                                var iconClass = 'ti-file';
                                if (file.type.includes('pdf')) {
                                    iconClass = 'ti-file-type-pdf';
                                } else if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
                                    iconClass = 'ti-file-type-doc';
                                } else if (file.type.includes('excel') || file.name.endsWith('.xls') || file.name.endsWith('.xlsx')) {
                                    iconClass = 'ti-file-type-xls';
                                }
                                
                                var $icon = $('<div class="text-center mb-1"><i class="ti ' + iconClass + '" style="font-size:32px;color:#6c757d;"></i></div>');
                                $filePreview.append($icon);
                                
                                // Tên file
                                var $fileName = $('<div class="small text-muted" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + file.name + '</div>');
                                $filePreview.append($fileName);
                                
                                // Nút xóa
                                var $removeBtn = $('<button type="button" class="btn-remove-file position-absolute" style="top:-8px;right:-8px;background:#dc3545;color:white;border:none;border-radius:50%;width:20px;height:20px;font-size:12px;cursor:pointer;line-height:1;">×</button>');
                                $removeBtn.data('file-index', i);
                                $filePreview.append($removeBtn);
                            }
                            
                            $previewContainer.append($filePreview);
                        }
                        
                        // Xử lý nút xóa file
                        $previewContainer.off('click', '.btn-remove-file').on('click', '.btn-remove-file', function() {
                            var $btn = $(this);
                            var fileIndex = parseInt($btn.data('file-index'));
                            var dt = new DataTransfer();
                            var files = $input[0].files;
                            
                            // Xóa file khỏi DataTransfer
                            for (var j = 0; j < files.length; j++) {
                                if (j !== fileIndex) {
                                    dt.items.add(files[j]);
                                }
                            }
                            
                            // Cập nhật file input
                            $input[0].files = dt.files;
                            
                            // Trigger change để cập nhật lại preview
                            $input.trigger('change');
                        });
                    }
                });

                // Xử lý submit form "Yêu cầu confirm lại"
                $('.btn-submit-request-confirm-again').on('click', function() {
                    var $form = $(this).closest('.form-inter-request-confirm-again');
                    var message = $form.find('.inter-request-confirm-again-message').val();
                    var filesInput = $form.find('.inter-request-confirm-again-files')[0];
                    
                    if (!message || message.trim() === '') {
                        msgWarning('Vui lòng nhập nội dung yêu cầu confirm lại');
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang gửi...');
                    
                    var formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('confirmed', 0);
                    formData.append('message', message || '');
                    
                    if (filesInput && filesInput.files && filesInput.files.length > 0) {
                        for (var i = 0; i < filesInput.files.length; i++) {
                            formData.append('files[]', filesInput.files[i]);
                        }
                    }
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.inter-confirm-received', $quoteRequest->id) }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã gửi yêu cầu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể gửi yêu cầu');
                                $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi gửi yêu cầu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-send"></i> @lang("Gửi")');
                        }
                    });
                });
            }

            // Handle mark cannot quote
            if (canMarkCannotQuote) {
                $('#btn-submit-cannot-quote').on('click', function() {
                    var reason = $('#cannot-quote-reason').val();
                    
                    if (!reason || reason.trim() === '') {
                        msgWarning('Vui lòng nhập lý do không báo giá được');
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('Đang xử lý...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.mark-cannot-quote', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            reason: reason
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã đánh dấu');
                                $('#modalCannotQuote').modal('hide');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể đánh dấu');
                                $btn.prop('disabled', false).html('@lang("Xác nhận")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi đánh dấu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('@lang("Xác nhận")');
                        }
                    });
                });
            }

            // Handle mark quoted to sale
            if (canMarkQuotedToSale) {
                $('#btn-mark-quoted-to-sale').on('click', function() {
                    if (!confirm('Bạn có chắc chắn muốn đánh dấu đã báo giá Sale?')) {
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.mark-quoted-to-sale', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã đánh dấu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể đánh dấu');
                                $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã báo giá Sale")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi đánh dấu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã báo giá Sale")');
                        }
                    });
                });
            }

            // Handle mark quoted to customer
            if (canMarkQuotedToCustomer) {
                $('#btn-mark-quoted-to-customer').on('click', function() {
                    if (!confirm('Bạn có chắc chắn muốn đánh dấu đã báo giá khách?')) {
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.mark-quoted-to-customer', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã đánh dấu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể đánh dấu');
                                $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã báo giá khách")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi đánh dấu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã báo giá khách")');
                        }
                    });
                });
            }

            // Handle mark PO received
            if (canMarkPOReceived) {
                $('#btn-mark-po-received').on('click', function() {
                    if (!confirm('Bạn có chắc chắn muốn đánh dấu đã có PO?')) {
                        return;
                    }
                    
                    var $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Đang xử lý...');
                    
                    $.ajax({
                        url: '{{ route('cms.quote_request.mark-po-received', $quoteRequest->id) }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSuccess(response.message || 'Đã đánh dấu');
                                setTimeout(function() {
                                    if (response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                }, 1000);
                            } else {
                                msgError(response.message || 'Không thể đánh dấu');
                                $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã có PO")');
                            }
                        },
                        error: function(xhr) {
                            var message = 'Lỗi khi đánh dấu';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            msgError(message);
                            $btn.prop('disabled', false).html('<i class="ti ti-check"></i> @lang("Đã có PO")');
                        }
                    });
                });
            }

            // Cập nhật editable cho quantity và inter_note khi đã chọn inter (chỉ Admin/LeaderSale edit)
            if (canLeaderEdit && selectedInterId) {
                // Quantity không editable cho Leader
                $('#details-grid').jqGrid('setColProp', 'quantity', { editable: false });
                // Inter note không editable cho Leader (nhưng vẫn editable cho Inter)
                if (!isInter) {
                    $('#details-grid').jqGrid('setColProp', 'inter_note', { editable: false });
                }
            }


            $('.ui-widget-overlay, .jqgrid-overlay').remove();

            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if ($(node).hasClass('ui-widget-overlay') || $(node).hasClass(
                                    'jqgrid-overlay')) {
                                $(node).remove();
                            }
                            $(node).find('.ui-widget-overlay, .jqgrid-overlay').remove();
                        }
                    });
                });
            });
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    window.location.href = '{{ route('cms.quote_request.index') }}';
                }
                if (isInter && (e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    $('#btn-save-inter-details').click();
                }
            });
        });
    </script>
@endpush
