@php
    $currentAdmin = get_auth_admin();
    $statusValue = $debt->status instanceof \Domains\Core\Enums\DebtStatus ? $debt->status->value : ($debt->status ?? 1);
    $isAdmin = $currentAdmin && $currentAdmin->role === \Domains\Core\Enums\AdminRole::ADMIN;
    $isAccountant = $currentAdmin && $currentAdmin->role === \Domains\Core\Enums\AdminRole::ACCOUNTANT;
@endphp

<div class="row">
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Số hóa đơn'):</strong> {{ $debt->invoice_number ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Sale'):</strong> {{ ($debt->sale->code ?? '') . ($debt->sale && $debt->sale->code ? ' - ' : '') . ($debt->sale->fullname ?? '-') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Sale Leader'):</strong> {{ ($debt->saleLeader->code ?? '') . ($debt->saleLeader && $debt->saleLeader->code ? ' - ' : '') . ($debt->saleLeader->fullname ?? '-') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Khách hàng'):</strong> {{ $debt->customer->name ?? '-' }}</span>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Loại KH'):</strong> {{ $debt->customer_type ? ($debt->customer_type == 1 ? 'EU' : ($debt->customer_type == 2 ? 'TM' : 'CN')) : '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Ngày xuất HĐ'):</strong> {{ $debt->invoice_date ? $debt->invoice_date->format('d/m/Y') : '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Ngày công nợ'):</strong> {{ $debt->debt_aging_date ? $debt->debt_aging_date->format('d/m/Y') : '-' }}</span>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Tổng giá PO'):</strong> {{ number_format($debt->total_po_price, 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('VAT %'):</strong> {{ $debt->vat_percent ?? 10 }}%</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Tổng thanh toán'):</strong> {{ number_format($debt->total_payment_amount, 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Tiền trả trước'):</strong> {{ number_format($debt->advance_payment, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Cảnh báo hạn thanh toán'):</strong> 
                <span class="badge {{ $debt->status->badge() }}">{{ $debt->due_date_warning ?? $debt->status->description() }}</span>
            </span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('PO liên quan'):</strong> {{ $debt->related_pos ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Số tiền còn lại'):</strong> {{ number_format($debt->remaining_amount, 0, ',', '.') }}</span>
        </div>
    </div>
    <div class="col-md-3 col-12">
        <div class="mb-3">
            <span><strong>@lang('Trạng thái'):</strong> 
                <span class="badge {{ $debt->status->badge() }}">{{ $debt->status->description() }}</span>
            </span>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="mb-3">
            <span><strong>@lang('Phương thức thanh toán'):</strong> {{ $debt->payment_method ?? '-' }}</span>
        </div>
    </div>
    <div class="col-md-6 col-12">
        <div class="mb-3">
            <span><strong>@lang('Ghi chú kế toán'):</strong> {{ $debt->accounting_note ?? '-' }}</span>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5>@lang('Chi tiết')</h5>
    <div class="ui-jqgrid-view table-responsive">
        <table id="details-grid"></table>
        <div id="details-pager"></div>
    </div>
</div>

<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5>@lang('Thanh toán')</h5>
        <div>
            <button type="button" class="btn btn-primary small" id="btn-refresh-payments">
               Làm mới
            </button>
            @if($isAdmin || $isAccountant)
                <button type="button" class="btn btn-primary small" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                   Thêm thanh toán
                </button>
            @endif
        </div>
    </div>
    <div class="ui-jqgrid-view table-responsive">
        <table id="payments-grid"></table>
        <div id="payments-pager"></div>
    </div>
    @if($debt->attached_file && count($debt->attached_file) > 0)
        <div class="mt-2">
            <strong>File đính kèm:</strong>
            @foreach($debt->attached_file as $file)
                @php
                    $filePath = is_array($file) ? ($file['url'] ?? $file) : $file;
                    $filePath = str_replace('/public/', '', $filePath);
                    $filePath = str_replace('public/', '', $filePath);
                    if (!str_starts_with($filePath, '/')) {
                        $filePath = '/' . $filePath;
                    }
                    $fileUrl = asset($filePath);
                    $fileName = is_array($file) ? ($file['name'] ?? basename($filePath)) : basename($filePath);
                @endphp
                <a href="{{ $fileUrl }}" target="_blank" class="ms-2">
                    <i class="ti ti-folder"></i> {{ $fileName }}
                </a>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal Add Payment -->
@if($isAdmin || $isAccountant)
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm thanh toán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="add-payment-form">
                @csrf
                <input type="hidden" name="debt_id" value="{{ $debt->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ngày thanh toán <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="payment_date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số tiền thanh toán <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="payment_amount" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Diễn giải/Số chứng từ</label>
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File đính kèm</label>
                        <input type="file" class="form-control" name="attached_file" accept=".pdf,.doc,.docx,.xls,.xlsx,image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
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
        @if(($isAdmin || $isAccountant) && $statusValue !== \Domains\Core\Enums\DebtStatus::COMPLETED->value)
            <button type="button" class="btn btn-primary" id="btn-complete-debt">
                Hoàn thành
            </button>
        @endif
    </div>
</div>

@push('js')
<script>
$(document).ready(function() {
    // Hàm format số với dấu phẩy ngăn cách hàng nghìn, hỗ trợ số thập phân
    function formatPrice(value) {
        if (!value && value !== 0) return '';
        var str = String(value);
        // Bỏ tất cả dấu phẩy và khoảng trắng (giữ lại dấu chấm cho số thập phân)
        str = str.replace(/[, ]/g, '');

        // Kiểm tra xem có phải là số hợp lệ không
        if (!/^-?\d*\.?\d*$/.test(str)) return value;

        // Chuyển sang số để kiểm tra phần thập phân
        var num = parseFloat(str);
        if (isNaN(num)) return value;

        // Tách phần nguyên và phần thập phân
        var parts = str.split('.');
        var integerPart = parts[0] || '0';
        var decimalPart = parts[1];

        // Format phần nguyên với dấu phẩy ngăn cách hàng nghìn
        integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        // Chỉ hiển thị phần thập phân nếu có giá trị khác 0
        if (decimalPart !== undefined && decimalPart !== '') {
            // Bỏ các số 0 ở cuối phần thập phân
            decimalPart = decimalPart.replace(/0+$/, '');
            // Nếu còn phần thập phân sau khi bỏ số 0, hiển thị
            if (decimalPart !== '') {
                return integerPart + '.' + decimalPart;
            }
        }

        // Kiểm tra nếu số có phần thập phân nhưng bằng 0 (ví dụ: 1000.0)
        if (num % 1 === 0) {
            return integerPart;
        }

        return integerPart;
    }

    // Hàm bỏ format (chuyển về số thuần)
    function unformatPrice(value) {
        if (!value && value !== 0) return '';
        var str = String(value);
        // Bỏ tất cả khoảng trắng
        str = str.replace(/ /g, '');
        // Bỏ dấu phẩy (phân cách hàng nghìn)
        str = str.replace(/,/g, '');
        // Xử lý dấu chấm: 
        // Trong tiếng Việt, dấu chấm thường là phân cách hàng nghìn (165.000)
        // Dấu phẩy thường là thập phân (165,5)
        // Nhưng để đơn giản và an toàn: bỏ tất cả dấu chấm trừ dấu chấm cuối nếu phần sau có <= 2 chữ số
        var parts = str.split('.');
        if (parts.length > 1) {
            var lastPart = parts[parts.length - 1];
            // Nếu phần sau dấu chấm cuối có 3 chữ số -> đó là phân cách hàng nghìn, bỏ tất cả dấu chấm
            if (lastPart.length === 3) {
                return parts.join('');
            }
            // Nếu phần sau có 1-2 chữ số -> có thể là thập phân, chỉ giữ lại dấu chấm cuối
            if (lastPart.length <= 2 && parts.length === 2) {
                return parts[0] + '.' + lastPart;
            }
            // Các trường hợp khác: bỏ tất cả dấu chấm
            return parts.join('');
        }
        return str;
    }

    var debtId = {{ $debt->id }};
    var details = {!! json_encode($debt->details) !!};
    var payments = {!! json_encode($debt->payments) !!};

    // Initialize details grid
    $("#details-grid").jqGrid({
        datatype: "local",
        data: details.map(function(detail, index) {
            return {
                id: detail.id,
                po_detail_code: detail.po_detail_code || '',
                order_date: detail.order_date || '',
                product_description: detail.product_description || '',
                invoice_name: detail.invoice_name || '',
                brand_id: detail.brand ? detail.brand.name : '',
                quantity: detail.quantity || 0,
                unit: detail.unit || '',
                unit_price: detail.unit_price || 0,
                total_po_price: detail.total_po_price || 0,
                vat_amount: detail.vat_amount || 0,
                total_amount: detail.total_amount || 0
            };
        }),
        colNames: ['ID', 'No', 'PO Chi tiết', 'Ngày đặt hàng', 'Mô tả sản phẩm', 'Tên xuất hóa đơn', 
            'Hãng', 'Số lượng', 'Đơn vị tính', 'Đơn giá', 'Tổng giá PO', 'Tiền thuế VAT', 'Tổng cộng'
        ],
        colModel: [
            {name: 'id', index: 'id', width: 0, hidden: true, key: true},
            {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                return options.rowId;
            }},
            {name: 'po_detail_code', index: 'po_detail_code', width: 150},
            {name: 'order_date', index: 'order_date', width: 120, formatter: function(cellvalue) {
                if (!cellvalue) return '';
                var date = new Date(cellvalue);
                return date.toLocaleDateString('vi-VN');
            }},
            {name: 'product_description', index: 'product_description', width: 300},
            {name: 'invoice_name', index: 'invoice_name', width: 200},
            {name: 'brand_id', index: 'brand_id', width: 150},
            {name: 'quantity', index: 'quantity', width: 100, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                var num = parseFloat(cellvalue);
                return isNaN(num) ? cellvalue : num % 1 === 0 ? num.toString() : num.toFixed(2);
            }},
            {name: 'unit', index: 'unit', width: 100},
            {name: 'unit_price', index: 'unit_price', width: 120, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }},
            {name: 'total_po_price', index: 'total_po_price', width: 120, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }},
            {name: 'vat_amount', index: 'vat_amount', width: 120, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }},
            {name: 'total_amount', index: 'total_amount', width: 120, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }}
        ],
        rowNum: -1,
        pager: '#details-pager',
        viewrecords: true,
        sortorder: "asc",
        caption: "",
        height: 'auto',
        autowidth: true,
        shrinkToFit: true
    });

    // Function để thêm row tổng cộng
    function addTotalRow() {
        // Xóa row tổng cộng cũ nếu có
        $('#details-grid').find('tr.jqgrow.total-row').remove();

        var allRowIds = $('#details-grid').jqGrid('getDataIDs');
        if (allRowIds.length === 0) return;

        var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
        var totalSum = 0;
        var displayColumnName = 'total_amount';

        // Tính tổng từ cột total_amount
        var totalColIndex = -1;
        colModel.forEach(function(col, index) {
            if (col.name === displayColumnName) {
                totalColIndex = index;
            }
        });
        
        allRowIds.forEach(function(rowId) {
            var value = 0;
            var grid = $('#details-grid');
            
            // Ưu tiên lấy từ internal gridData (raw unformatted data)
            try {
                var gridData = grid.jqGrid('getGridParam', 'data');
                if (gridData) {
                    for (var i = 0; i < gridData.length; i++) {
                        if (gridData[i] && (gridData[i].id == rowId || String(gridData[i].id) === String(rowId))) {
                            var rawValue = gridData[i][displayColumnName];
                            if (rawValue !== null && rawValue !== '' && rawValue !== undefined) {
                                // Raw value từ database đã là số, không cần unformat
                                value = parseFloat(rawValue) || 0;
                                break;
                            }
                        }
                    }
                }
            } catch (e) {
                // Bỏ qua nếu không lấy được
            }
            
            // Nếu không có từ gridData, thử lấy từ cell DOM và unformat
            if ((!value || value === 0) && totalColIndex >= 0) {
                try {
                    var $row = grid.find('tr#' + rowId);
                    if ($row.length > 0) {
                        var $cell = $row.find('td:eq(' + totalColIndex + ')');
                        if ($cell.length > 0) {
                            var cellText = $cell.text().trim();
                            if (cellText && cellText !== '') {
                                value = parseFloat(unformatPrice(cellText)) || 0;
                            }
                        }
                    }
                } catch (e) {
                    // Bỏ qua nếu không lấy được
                }
            }
            
            // Fallback cuối cùng: lấy từ getRowData và unformat
            if ((!value || value === 0)) {
                try {
                    var rowData = grid.jqGrid('getRowData', rowId);
                    if (rowData[displayColumnName] !== undefined && rowData[displayColumnName] !== null && rowData[displayColumnName] !== '') {
                        value = parseFloat(unformatPrice(String(rowData[displayColumnName]))) || 0;
                    }
                } catch (e) {
                    // Bỏ qua
                }
            }
            
            if (!isNaN(value) && value > 0) {
                totalSum += value;
            }
        });

        // Tạo row tổng cộng
        var $grid = $('#details-grid');
        var $tbody = $grid.find('tbody:first');
        var $totalRow = $('<tr class="jqgrow total-row" role="row"></tr>');
        $totalRow.css({
            'background-color': '#006eae99',
            'color': 'white',
            'font-weight': 'bold',
            'font-size': '16px',
            'border-top': '1px solid #ddd',
            'border-bottom': '1px solid #ddd'
        });

        // Đếm số cột hiển thị để tìm vị trí giữa
        var visibleCols = colModel.filter(function(col) {
            return !col.hidden;
        });
        var middleIndex = Math.floor(visibleCols.length / 2);
        var currentVisibleIndex = 0;

        // Chỉ tạo cell cho các cột hiển thị (không ẩn)
        colModel.forEach(function(col, index) {
            if (col.hidden) {
                return;
            }
            
            var $cell = $('<td role="gridcell"></td>');
            
            // Loại bỏ border cho tất cả các cell với !important và set font-size
            var baseStyle = 'border-left: none !important; border-right: none !important; border-top: none !important; border-bottom: none !important; font-size: 16px !important;';

            if (col.name === displayColumnName) {
                // Cột total - hiển thị tổng đã format
                $cell.attr('style', baseStyle + ' text-align: right !important; font-weight: bold !important;');
                if (totalSum > 0) {
                    $cell.text(formatPrice(totalSum));
                } else {
                    $cell.text('0');
                }
            } else if (currentVisibleIndex === middleIndex && col.name !== displayColumnName) {
                // Cột giữa - hiển thị "Tổng cộng"
                $cell.attr('style', baseStyle + ' text-align: center !important; font-weight: bold !important;');
                $cell.text('Tổng cộng');
            } else {
                // Cột khác - để trống
                $cell.attr('style', baseStyle);
                $cell.text('');
            }

            $totalRow.append($cell);
            currentVisibleIndex++;
        });

        // Vô hiệu hóa tất cả tương tác với row tổng cộng
        $totalRow.attr('data-total-row', 'true');
        $totalRow.on('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            return false;
        });
        $totalRow.on('dblclick', function(e) {
            e.stopPropagation();
            e.preventDefault();
            return false;
        });
        $totalRow.on('mousedown', function(e) {
            e.stopPropagation();
            e.preventDefault();
            return false;
        });
        $totalRow.find('td').on('click dblclick mousedown', function(e) {
            e.stopPropagation();
            e.preventDefault();
            return false;
        });

        $tbody.append($totalRow);
        
        // Đảm bảo row tổng cộng không được select
        setTimeout(function() {
            $('#details-grid').jqGrid('setRowData', $totalRow.attr('id'), null);
            $totalRow.removeClass('ui-state-highlight ui-state-hover');
        }, 100);
    }

    // Thêm row tổng cộng sau khi grid được khởi tạo
    setTimeout(function() {
        addTotalRow();
    }, 200);

    // Cập nhật lại row tổng cộng khi có thay đổi
    $(document).on('jqGridAfterInsertRow', '#details-grid', function() {
        setTimeout(function() {
            addTotalRow();
        }, 100);
    });

    // Prevent click và edit trên row tổng cộng
    $(document).on('click', '#details-grid tbody tr.total-row, #details-grid tbody tr[data-total-row="true"]', function(e) {
        e.stopPropagation();
        e.preventDefault();
        $(this).removeClass('ui-state-highlight ui-state-hover');
        return false;
    });

    $(document).on('dblclick', '#details-grid tbody tr.total-row, #details-grid tbody tr[data-total-row="true"]', function(e) {
        e.stopPropagation();
        e.preventDefault();
        return false;
    });

    // Initialize payments grid
    $("#payments-grid").jqGrid({
        datatype: "local",
        data: payments.map(function(payment, index) {
            return {
                id: payment.id,
                payment_date: payment.payment_date || '',
                payment_amount: payment.payment_amount || 0,
                payment_instance: payment.payment_instance || 1,
                description: payment.description || '',
                overdue_days: payment.overdue_days || 0,
                late_payment_fee: payment.late_payment_fee || 0
            };
        }),
        colNames: ['ID', 'No', 'Ngày thanh toán', 'Số tiền thanh toán', 'Lần thanh toán', 
            'Diễn giải/Số chứng từ', 'Số ngày quá hạn', 'Chi phí sử dụng tiền thanh toán trễ'
        ],
        colModel: [
            {name: 'id', index: 'id', width: 0, hidden: true, key: true},
            {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                return options.rowId;
            }},
            {name: 'payment_date', index: 'payment_date', width: 120, formatter: function(cellvalue) {
                if (!cellvalue) return '';
                var date = new Date(cellvalue);
                return date.toLocaleDateString('vi-VN');
            }},
            {name: 'payment_amount', index: 'payment_amount', width: 150, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }},
            {name: 'payment_instance', index: 'payment_instance', width: 100, align: 'center'},
            {name: 'description', index: 'description', width: 300},
            {name: 'overdue_days', index: 'overdue_days', width: 120, align: 'center'},
            {name: 'late_payment_fee', index: 'late_payment_fee', width: 200, align: 'right', formatter: function(cellvalue) {
                if (cellvalue == null || cellvalue === '') return '';
                return formatPrice(cellvalue);
            }}
        ],
        rowNum: 10,
        rowList: [10, 20, 30, 50, 100],
        pager: '#payments-pager',
        viewrecords: true,
        sortorder: "asc",
        caption: "",
        height: 'auto',
        autowidth: true,
        shrinkToFit: true
    });

    $('#btn-refresh-payments').on('click', function() {
        location.reload();
    });

    @if($isAdmin || $isAccountant)
    $('#add-payment-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: '{{ route('cms.debt.add-payment', $debt->id) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    msgSuccess('Đã thêm thanh toán thành công');
                    $('#addPaymentModal').modal('hide');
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
    });

    $('#btn-complete-debt').on('click', function() {
        if (confirm('Bạn có chắc chắn muốn chuyển công nợ này sang trạng thái Hoàn thành?')) {
            $.ajax({
                url: '{{ route('cms.debt.complete', $debt->id) }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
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
    @endif
});
</script>
@endpush
