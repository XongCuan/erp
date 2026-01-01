<div class="col-12">
    <div class="row">
        {{-- Row 1: Số PO, Nhân viên sale, Khách hàng, Báo giá --}}
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Số PO')</label>
                <input type="text" class="form-control" value="" readonly disabled placeholder="Mã tự động sinh">
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Nhân viên sale')</label>
                @php
                    $currentAdmin = get_auth_admin();
                    $defaultSaleId = old('purchase_order.sale_id');
                    $isSaleOrLeaderSale = $currentAdmin ? $currentAdmin->isSaleOrLeaderSale() : false;
                    if (!$defaultSaleId && $isSaleOrLeaderSale) {
                        $defaultSaleId = $currentAdmin->id;
                    }
                @endphp
                <x-core-select name="purchase_order[sale_id]" :value="$defaultSaleId" :disabled="$isSaleOrLeaderSale">
                    <option value="">@lang('--Chọn Nhân viên sale--')</option>
                    @foreach ($saleAdmins as $sale)
                        <option value="{{ $sale->id }}" {{ $defaultSaleId == $sale->id ? 'selected' : '' }}>
                            {{ $sale->code ?? '' }} - {{ $sale->fullname }}</option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <div class="wrap-select2">
                    <label class="form-label">@lang('Khách hàng') <span class="text-danger">*</span></label>
                    <select name="purchase_order[customer_id]" id="customer-select" class="form-select select2-bs5-ajax"
                        data-url="{{ route('cms.customer.get-list') }}" data-placeholder="@lang('--Chọn Khách hàng--')" required>
                        <option value="">@lang('--Chọn Khách hàng--')</option>
                        @if (old('purchase_order.customer_id'))
                            @php
                                $selectedCustomer = \Domains\Customer\Models\Customer::find(
                                    old('purchase_order.customer_id'),
                                );
                            @endphp
                            @if ($selectedCustomer)
                                <option value="{{ $selectedCustomer->id }}" selected>{{ $selectedCustomer->name }}
                                </option>
                            @endif
                        @endif
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <div class="wrap-select2">
                    <label class="form-label">@lang('Báo giá') <span class="text-danger">*</span></label>
                    <select name="purchase_order[quote_request_ids][]" id="quote-request-select"
                        class="form-select select2-bs5" data-placeholder="@lang('--Chọn Báo giá--')" multiple required>
                    </select>
                </div>
            </div>
        </div>

        {{-- Row 2: Ngày PO, Ngày đặt hàng, Phương thức thanh toán, Trạng thái chung --}}
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Ngày PO')</label>
                <input type="date" class="form-control" name="purchase_order[po_date]"
                    value="{{ old('purchase_order.po_date', date('Y-m-d')) }}">
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Ngày đặt hàng')</label>
                <input type="date" class="form-control" name="purchase_order[order_date]"
                    value="{{ old('purchase_order.order_date', date('Y-m-d')) }}" readonly onfocus="this.blur()">
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Phương thức thanh toán')</label>
                @php
                    $paymentMethods = $paymentMethods ?? collect();
                @endphp
                <select name="purchase_order[payment_method]" class="form-select">
                    <option value="">@lang('--Chọn Phương thức thanh toán--')</option>
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->name }}"
                            {{ old('purchase_order.payment_method') == $method->name ? 'selected' : '' }}>
                            {{ $method->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-3">
                <label class="form-label">@lang('Trạng thái chung')</label>
                <x-core-select name="purchase_order[status]" :value="old('purchase_order.status', \Domains\Core\Enums\PurchaseOrderStatus::RESERVE_FOR_PO->value)" :disabled="true">
                    @foreach (\Domains\Core\Enums\PurchaseOrderStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->description() }}</option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <span class="form-label">@lang('Chi tiết đơn đặt hàng')</span>
        <div class="">
            <div class="ui-jqgrid-view table-responsive">
                <table id="details-grid"></table>
                <div id="details-pager"></div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <span class="form-label">@lang('Phiếu hoa hồng')</span>
        <div class="">
            <div class="ui-jqgrid-view table-responsive">
                <table id="commission-slips-grid"></table>
                <div id="commission-slips-pager"></div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6 col-12">
            <label class="form-label">@lang('File PO Khách hàng') <span class="text-danger">*</span></label>
            <div class="d-flex gap-2 align-items-center mb-3">
                <button type="button" class="btn btn-success small" id="btn-choose-customer-po-file">
                    <i class="ti ti-plus"></i> @lang('Chọn file...')
                </button>
                <button type="button" class="btn btn-danger small" id="btn-delete-customer-po-file">
                    <i class="ti ti-trash"></i> @lang('Xóa')
                </button>
                <x-core-input-checkbox name="delete_customer_po_files" :label="''" :value="true" />
            </div>
            <div id="customer-po-files-preview" class="row g-2"></div>
            <input type="file" id="customer-po-file-input" name="customer_po_file[]" multiple style="display: none;"
                accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
        </div>
        <div class="col-md-6 col-12">
            <label class="form-label">@lang('File nameplate')</label>
            <div class="d-flex gap-2 align-items-center mb-3">
                <button type="button" class="btn btn-success small" id="btn-choose-nameplate-file">
                    <i class="ti ti-plus"></i> @lang('Chọn file...')
                </button>
                <button type="button" class="btn btn-danger small" id="btn-delete-nameplate-file">
                    <i class="ti ti-trash"></i> @lang('Xóa')
                </button>
                <x-core-input-checkbox name="delete_nameplate_files" :label="''" :value="true" />
            </div>
            <div id="nameplate-files-preview" class="row g-2"></div>
            <input type="file" id="nameplate-file-input" name="nameplate_file[]" multiple style="display: none;"
                accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
        </div>
    </div>
</div>

@push('libs-css')
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/css/ui.jqgrid.min.css">
    <link href="{{ asset('/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
    <style>
        #quote-request-select+.select2-container .select2-selection__rendered {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
        }

        #quote-request-select+.select2-container .select2-selection__choice {
            display: inline-flex;
            margin: 2px 4px 2px 0;
            flex-shrink: 0;
        }

        #quote-request-select+.select2-container .select2-selection__choice__remove {
            margin-right: 4px;
        }

        #quote-request-select+.select2-container .select2-search--inline {
            flex-shrink: 0;
        }

        #quote-request-select+.select2-container .select2-search--inline .select2-search__field {
            min-width: 150px;
        }

        /* Fix z-index cho select2 trong jqGrid */
        .select2-container {
            z-index: 9999 !important;
        }

        .select2-dropdown {
            z-index: 9999 !important;
        }

        .ui-jqgrid-btable .select2-container {
            z-index: 9999 !important;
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
        function openPopup(url, title, reloadSelector) {
            var width = Math.floor(screen.width * 0.85);
            var height = Math.floor(screen.height * 0.85);
            var left = Math.floor((screen.width - width) / 2);
            var top = Math.floor((screen.height - height) / 2);
            var popup = window.open(
                url,
                title,
                'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top +
                ',resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no'
            );

            if (popup) {
                popup.focus();
                var checkClosed = setInterval(function() {
                    if (popup.closed) {
                        clearInterval(checkClosed);
                        if (reloadSelector) {
                            var $select = $(reloadSelector);
                            if ($select.length && $select.data('select2')) {
                                $select.trigger('select2:select');
                            }
                        }
                    }
                }, 500);
            }
            return false;
        }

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
                // Bỏ tất cả dấu phẩy và khoảng trắng (giữ lại dấu chấm cho số thập phân)
                return String(value).replace(/[, ]/g, '');
            }

            var $saleSelect = $('select[name="purchase_order[sale_id]"]');
            var $customerSelect = $('#customer-select');
            var $quoteRequestSelect = $('#quote-request-select');

            // Initialize customer select with AJAX (empty initially, requires sale_id)
            $customerSelect.select2({
                theme: 'bootstrap-5',
                placeholder: '@lang('--Chọn Khách hàng--')',
                allowClear: true,
                ajax: {
                    url: '{{ route('cms.customer.get-list') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var saleId = $saleSelect.val();
                        // Don't make request if no sale_id
                        if (!saleId) {
                            return {
                                q: '',
                                sale_id: null
                            };
                        }
                        return {
                            q: params.term || '',
                            sale_id: saleId
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results || []
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0
            });

            // Initialize quote request select with multiple selection
            $quoteRequestSelect.select2({
                placeholder: '@lang('--Chọn Báo giá--')',
                language: "vi",
                theme: 'bootstrap-5',
                allowClear: true,
                multiple: true,
                ajax: {
                    delay: 250,
                    url: '{{ route('cms.purchase_order.get-quote-requests') }}',
                    dataType: 'json',
                    data: function(params) {
                        var saleId = $saleSelect.val();
                        var customerId = $customerSelect.val();
                        return {
                            q: params.term || '',
                            sale_id: saleId,
                            customer_id: customerId
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results || []
                        };
                    },
                    cache: true
                }
            });

            // Handle sale change
            $saleSelect.on('change', function() {
                var saleId = $(this).val();

                // Clear customer and quote request
                $customerSelect.val(null).trigger('change');
                $quoteRequestSelect.val(null).trigger('change');

                // If sale is selected, allow customer selection
                // If no sale selected, disable customer selection
                if (saleId) {
                    $customerSelect.prop('disabled', false);
                } else {
                    $customerSelect.prop('disabled', true);
                    $customerSelect.empty().append('<option value="">@lang('--Chọn Khách hàng--')</option>');
                    $quoteRequestSelect.prop('disabled', true);
                }
            });

            // Handle customer change
            $customerSelect.on('change', function() {
                var customerId = $(this).val();
                var saleId = $saleSelect.val();

                // Clear quote request and details grid
                $quoteRequestSelect.val(null).trigger('change');
                $("#details-grid").jqGrid('clearGridData');

                // Clear contact person in commission slips when customer changes
                var allSlipIds = $("#commission-slips-grid").jqGrid('getDataIDs');
                allSlipIds.forEach(function(rowId) {
                    var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowId);
                    if (rowData.contact_person) {
                        $("#commission-slips-grid").jqGrid('setCell', rowId, 'contact_person', '');
                        $("#commission-slips-grid").jqGrid('setCell', rowId, 'recipient_name', '');
                        $("#commission-slips-grid").jqGrid('setCell', rowId, 'account_number', '');
                        $("#commission-slips-grid").jqGrid('setCell', rowId, 'bank', '');
                    }
                    // Destroy select2 để reload khi edit lại
                    var $select = $('.contact-select-' + rowId);
                    if ($select.length && $select.data('select2')) {
                        $select.select2('destroy');
                    }
                });

                // Enable/disable quote request based on selection
                if (saleId && customerId) {
                    $quoteRequestSelect.prop('disabled', false);
                } else {
                    $quoteRequestSelect.prop('disabled', true);
                }
            });

            // Handle quote request change - load details
            $quoteRequestSelect.on('change', function() {
                var quoteRequestIds = $(this).val();
                if (quoteRequestIds && quoteRequestIds.length > 0) {
                    loadQuoteRequestDetails(quoteRequestIds);
                } else {
                    $("#details-grid").jqGrid('clearGridData');
                    // Xóa row tổng cộng khi clear grid
                    $('#details-grid').find('tr.jqgrow.total-row').remove();
                }
            });

            function loadQuoteRequestDetails(quoteRequestIds) {
                $.ajax({
                    url: '{{ route('cms.purchase_order.get-quote-request-details') }}',
                    method: 'GET',
                    data: {
                        quote_request_ids: quoteRequestIds
                    },
                    success: function(response) {
                        if (response.details && response.details.length > 0) {
                            // Clear existing data
                            $("#details-grid").jqGrid('clearGridData');

                            // Add new rows
                            response.details.forEach(function(detail, index) {
                                var newRowId = 'row_' + (index + 1);
                                var newRowData = {
                                    detail_code: '',
                                    quote_request_detail_id: detail
                                        .quote_request_detail_id || '',
                                    quote_request_detail_code: detail
                                        .quote_request_detail_code || '',
                                    inter_id: detail.inter_id || '',
                                    inter_name: detail.inter_name || '',
                                    quote_request_id: detail.quote_request_id || '',
                                    quote_request_code: detail.quote_request_code || '',
                                    product_description: detail.product_description || '',
                                    invoice_name_sales: detail.invoice_name_sales || '',
                                    brand_id: detail.brand_id || '',
                                    brand_name: detail.brand_name || '',
                                    origin: detail.origin || '',
                                    unit: detail.unit || '',
                                    quoted_quantity: detail.quoted_quantity || 0,
                                    customer_order_quantity: detail
                                        .customer_order_quantity || 0,
                                    currency: detail.currency || '',
                                    manager_currency: detail.manager_currency || '',
                                    net_unit_price: detail.net_unit_price || 0,
                                    total_net_unit_price: detail.total_net_unit_price || 0,
                                    po_unit_price: detail.po_unit_price || '',
                                    total_po_unit_price: detail.total_po_unit_price || '',
                                    delivery_time: detail.delivery_time || '',
                                    com_percent: detail.com_percent || '',
                                    com_vnd: detail.com_vnd || '',
                                    total_com: detail.total_com || '',
                                    sale_note: detail.sale_note || ''
                                };
                                $("#details-grid").jqGrid('addRowData', newRowId, newRowData);
                            });
                            // Thêm row tổng cộng sau khi load xong
                            setTimeout(function() {
                                addTotalRow();
                            }, 300);
                        } else {
                            $("#details-grid").jqGrid('clearGridData');
                        }
                    },
                    error: function() {
                        msgError('Lỗi khi tải chi tiết báo giá.');
                        $("#details-grid").jqGrid('clearGridData');
                    }
                });
            }

            // Initialize: disable customer and quote request if no sale selected
            if (!$saleSelect.val()) {
                $customerSelect.prop('disabled', true);
                $quoteRequestSelect.prop('disabled', true);
            }

            // If there's old value for quote requests, set them
            @if (old('purchase_order.quote_request_ids'))
                var oldQuoteRequestIds = @json(old('purchase_order.quote_request_ids'));
                if (oldQuoteRequestIds && oldQuoteRequestIds.length > 0) {
                    setTimeout(function() {
                        $quoteRequestSelect.val(oldQuoteRequestIds).trigger('change');
                    }, 500);
                }
            @endif

            let detailIndex = 0;
            let commissionSlipIndex = 0;
            let customerPoFiles = [];
            let customerPoFilesData = [];
            let nameplateFiles = [];
            let nameplateFilesData = [];

            // Helper functions for real-time calculation
            function getCellValueDirectly(rowid, cellname, colModel) {
                // Tìm index của column
                var colIndex = -1;
                for (var i = 0; i < colModel.length; i++) {
                    if (colModel[i].name === cellname) {
                        colIndex = i;
                        break;
                    }
                }

                if (colIndex >= 0) {
                    var $row = $("#details-grid").find('tr#' + rowid);
                    if ($row.length > 0) {
                        var $cell = $row.find('td:eq(' + colIndex + ')');
                        if ($cell.length) {
                            // Lấy giá trị từ cell, bỏ qua input đang edit
                            var $input = $cell.find('input, textarea');
                            if ($input.length && $input.is(':focus')) {
                                return $input.val();
                            }
                            return $cell.text().trim() || $cell.html().trim();
                        }
                    }
                }

                // Fallback: lấy từ gridData
                var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                if (gridData) {
                    for (var i = 0; i < gridData.length; i++) {
                        if (gridData[i] && (String(gridData[i].id) === String(rowid) || gridData[i].id === rowid)) {
                            return gridData[i][cellname] || '';
                        }
                    }
                }
                return '';
            }

            function updateCellDirectly(rowid, cellname, value, colModel) {
                // Tìm index của column
                var colIndex = -1;
                for (var i = 0; i < colModel.length; i++) {
                    if (colModel[i].name === cellname) {
                        colIndex = i;
                        break;
                    }
                }

                if (colIndex >= 0) {
                    var $row = $("#details-grid").find('tr#' + rowid);
                    if ($row.length > 0) {
                        var $cell = $row.find('td:eq(' + colIndex + ')');
                        // Chỉ update nếu không có input đang focus trong cell này
                        if ($cell.length && !$cell.find('input:focus, textarea:focus').length) {
                            // Chỉ update nếu flag chưa được set (để tránh conflict)
                            // Flag sẽ được quản lý bởi hàm gọi updateCellDirectly
                            $cell.html(value);
                        }
                    }
                }
            }

            function calculateTotalPORealTime(rowid) {
                if (!rowid) return;

                // Tránh gọi khi đang tính toán từ afterSaveCell
                if (window._calculatingCells) {
                    return;
                }

                try {
                    var colModel = $("#details-grid").jqGrid('getGridParam', 'colModel');
                    if (!colModel) return;

                    var $row = $("#details-grid").find('tr#' + rowid);
                    if (!$row.length) return;

                    // Bỏ qua row tổng cộng
                    if ($row.hasClass('total-row') || $row.attr('data-total-row') === 'true') {
                        return;
                    }

                    // Set flag để tránh trigger events
                    window._calculatingCells = true;

                    // Lấy giá trị từ input đang được nhập hoặc từ cell
                    var qty = 0,
                        price = 0;

                    // Tìm input của customer_order_quantity
                    var qtyColIndex = -1;
                    for (var i = 0; i < colModel.length; i++) {
                        if (colModel[i].name === 'customer_order_quantity') {
                            qtyColIndex = i;
                            break;
                        }
                    }
                    if (qtyColIndex >= 0) {
                        var $qtyCell = $row.find('td:eq(' + qtyColIndex + ')');
                        var $qtyInput = $qtyCell.find('input');
                        if ($qtyInput.length && $qtyInput.is(':focus')) {
                            // Đang nhập vào field này, lấy giá trị từ input
                            var qtyValue = $qtyInput.val() || '';
                            qty = parseFloat(unformatPrice(String(qtyValue))) || 0;
                        } else {
                            // Không đang nhập, lấy từ cell
                            var qtyCell = getCellValueDirectly(rowid, 'customer_order_quantity', colModel);
                            qty = parseFloat(unformatPrice(String(qtyCell))) || 0;
                        }
                    }

                    // Tìm input của po_unit_price
                    var priceColIndex = -1;
                    for (var i = 0; i < colModel.length; i++) {
                        if (colModel[i].name === 'po_unit_price') {
                            priceColIndex = i;
                            break;
                        }
                    }
                    if (priceColIndex >= 0) {
                        var $priceCell = $row.find('td:eq(' + priceColIndex + ')');
                        var $priceInput = $priceCell.find('input');
                        if ($priceInput.length && $priceInput.is(':focus')) {
                            // Đang nhập vào field này, lấy giá trị từ input
                            var priceValue = $priceInput.val() || '';
                            price = parseFloat(unformatPrice(String(priceValue))) || 0;
                        } else {
                            // Không đang nhập, lấy từ cell
                            var priceCell = getCellValueDirectly(rowid, 'po_unit_price', colModel);
                            price = parseFloat(unformatPrice(String(priceCell))) || 0;
                        }
                    }

                    // Tính tổng: số lượng khách đặt × đơn giá PO
                    var total = qty * price;

                    // Chỉ hiển thị nếu cả 2 giá trị đều có và > 0
                    var formattedTotal = '';
                    if (qty > 0 && price > 0) {
                        formattedTotal = formatPrice(total);
                    }

                    // Update trực tiếp vào DOM (không cần set flag vì đã set ở trên)
                    updateCellDirectly(rowid, 'total_po_unit_price', formattedTotal, colModel);

                    // Cập nhật internal data của grid
                    var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                    if (gridData && gridData.length > 0) {
                        for (var i = 0; i < gridData.length; i++) {
                            if (gridData[i] && (String(gridData[i].id) === String(rowid) || gridData[i].id ===
                                    rowid)) {
                                gridData[i].total_po_unit_price = formattedTotal;
                                break;
                            }
                        }
                    }

                    // Reset flag sau một chút và gọi addTotalRow
                    setTimeout(function() {
                        window._calculatingCells = false;
                        // Gọi addTotalRow sau khi tính toán xong
                        if (!_addingTotalRow) {
                            addTotalRow();
                        }
                    }, 100);
                } catch (e) {
                    // Reset flag nếu có lỗi
                    window._calculatingCells = false;
                }
            }

            // Initialize details grid
            $("#details-grid").jqGrid({
                datatype: "local",
                colNames: ['No', 'Mã chi tiết đơn đặt hàng', 'Mã chi tiết yêu cầu báo giá', 'Inter lấy giá',
                    'Mã yêu cầu báo giá', 'Mô tả sản phẩm', 'Tên xuất hóa đơn_Sales', 'Hãng', 'Xuất xứ',
                    'Đơn vị tính', 'Số lượng báo giá ra', 'Số lượng khách đặt', 'Đơn vị tiền tệ',
                    'Đơn vị tiền tệ (Manager)', 'Đơn giá net', 'Tổng đơn giá net', 'Đơn giá PO', 'Tổng đơn giá PO',
                    'Thời gian giao hàng', 'COM (%)', 'COM (VND)',
                    'Tổng COM', 'Ghi chú sale'
                ],
                colModel: [{
                        name: 'no',
                        index: 'no',
                        width: 60,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            var allRowIds = $("#details-grid").jqGrid('getDataIDs');
                            var rowIndex = allRowIds.indexOf(options.rowId);
                            if (rowIndex >= 0) {
                                return rowIndex + 1;
                            }
                            // Fallback: extract number from rowId
                            var match = options.rowId.match(/\d+/);
                            return match ? parseInt(match[0]) : '';
                        },
                        sortable: false
                    },
                    {
                        name: 'detail_code',
                        index: 'detail_code',
                        width: 160,
                        editable: false
                    },
                    {
                        name: 'quote_request_detail_id',
                        index: 'quote_request_detail_id',
                        width: 140,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            // Hiển thị code nếu có, nhưng lưu ID
                            if (rowObject.quote_request_detail_code) {
                                return rowObject.quote_request_detail_code;
                            }
                            return cellvalue || '';
                        },
                        unformat: function(cellvalue, options, cell) {
                            // Khi lấy giá trị để save, trả về ID từ rowObject
                            var rowData = $("#details-grid").jqGrid('getRowData', options.rowId);
                            return rowData.quote_request_detail_id || cellvalue || '';
                        }
                    },
                    {
                        name: 'inter_id',
                        index: 'inter_id',
                        width: 180,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            // Hiển thị tên inter nếu có, nhưng lưu ID
                            if (rowObject.inter_name) {
                                return rowObject.inter_name;
                            }
                            return cellvalue || '';
                        }
                    },
                    {
                        name: 'quote_request_id',
                        index: 'quote_request_id',
                        width: 140,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            // Hiển thị code nếu có, nhưng lưu ID
                            if (rowObject.quote_request_code) {
                                return rowObject.quote_request_code;
                            }
                            return cellvalue || '';
                        },
                        unformat: function(cellvalue, options, cell) {
                            // Khi lấy giá trị để save, trả về ID từ rowObject
                            var rowData = $("#details-grid").jqGrid('getRowData', options.rowId);
                            return rowData.quote_request_id || cellvalue || '';
                        }
                    },
                    {
                        name: 'product_description',
                        index: 'product_description',
                        width: 350,
                        editable: false
                    },
                    {
                        name: 'invoice_name_sales',
                        index: 'invoice_name_sales',
                        width: 240,
                        editable: true,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'brand_id',
                        index: 'brand_id',
                        width: 180,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            // Hiển thị tên brand nếu có, nhưng lưu ID
                            if (rowObject.brand_name) {
                                return rowObject.brand_name;
                            }
                            return cellvalue || '';
                        },
                        unformat: function(cellvalue, options, cell) {
                            // Khi lấy giá trị để save, trả về ID từ rowObject
                            var rowData = $("#details-grid").jqGrid('getRowData', options.rowId);
                            return rowData.brand_id || cellvalue || '';
                        }
                    },
                    {
                        name: 'origin',
                        index: 'origin',
                        width: 140,
                        editable: false
                    },
                    {
                        name: 'unit',
                        index: 'unit',
                        width: 120,
                        editable: false
                    },
                    {
                        name: 'quoted_quantity',
                        index: 'quoted_quantity',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'customer_order_quantity',
                        index: 'customer_order_quantity',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                                var value = $(elem).val();
                                if (value) {
                                    // Chỉ format nếu giá trị chưa được format
                                    var unformatted = unformatPrice(value);
                                    if (unformatted !== value) {
                                        $(elem).val(formatPrice(unformatted));
                                    } else {
                                        $(elem).val(formatPrice(value));
                                    }
                                }

                                // Format real-time trong lúc nhập và tính toán tổng giá PO
                                var formatTimeout;
                                var $input = $(elem);
                                var $row = $input.closest('tr');
                                var rowid = $row.attr('id');

                                $input.on('input', function() {
                                    var self = this;
                                    clearTimeout(formatTimeout);
                                    // Chỉ format nếu không phải đang nhập dấu chấm ở cuối
                                    var value = this.value;
                                    if (value && !value.endsWith('.')) {
                                        formatTimeout = setTimeout(function() {
                                            var cursorPos = self.selectionStart;
                                            var oldValue = self.value;
                                            // Unformat trước, sau đó format lại để đảm bảo đúng
                                            var unformatted = unformatPrice(
                                                oldValue);
                                            if (unformatted) {
                                                var newValue = formatPrice(
                                                    unformatted);
                                                if (oldValue !== newValue) {
                                                    self.value = newValue;
                                                    // Tính lại vị trí cursor sau khi format
                                                    var oldLength = oldValue.length;
                                                    var newLength = newValue.length;
                                                    var diff = newLength -
                                                    oldLength;
                                                    var newCursorPos = Math.min(
                                                        cursorPos + diff,
                                                        newLength);
                                                    self.setSelectionRange(
                                                        newCursorPos,
                                                        newCursorPos);
                                                }
                                            }

                                            // Tính toán và hiển thị tổng giá PO ngay lập tức
                                            calculateTotalPORealTime(rowid);
                                        }, 300);
                                    } else {
                                        // Tính toán ngay cả khi đang nhập dấu chấm
                                        calculateTotalPORealTime(rowid);
                                    }
                                });

                                // Focus vào input để có thể nhập ngay
                                setTimeout(function() {
                                    $(elem).focus().select();
                                }, 10);
                            }
                        },
                        unformat: function(cellvalue, options, cell) {
                            return unformatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'currency',
                        index: 'currency',
                        width: 120,
                        editable: false
                    },
                    {
                        name: 'manager_currency',
                        index: 'manager_currency',
                        width: 150,
                        editable: false,
                        align: 'right'
                    },
                    {
                        name: 'net_unit_price',
                        index: 'net_unit_price',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'total_net_unit_price',
                        index: 'total_net_unit_price',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'po_unit_price',
                        index: 'po_unit_price',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                                var value = $(elem).val();
                                if (value) {
                                    // Chỉ format nếu giá trị chưa được format
                                    var unformatted = unformatPrice(value);
                                    if (unformatted !== value) {
                                        $(elem).val(formatPrice(unformatted));
                                    } else {
                                        $(elem).val(formatPrice(value));
                                    }
                                }

                                // Format real-time trong lúc nhập và tính toán tổng giá PO
                                var formatTimeout;
                                var $input = $(elem);
                                var $row = $input.closest('tr');
                                var rowid = $row.attr('id');

                                $input.on('input', function() {
                                    var self = this;
                                    clearTimeout(formatTimeout);
                                    // Chỉ format nếu không phải đang nhập dấu chấm ở cuối
                                    var value = this.value;
                                    if (value && !value.endsWith('.')) {
                                        formatTimeout = setTimeout(function() {
                                            var cursorPos = self.selectionStart;
                                            var oldValue = self.value;
                                            // Unformat trước, sau đó format lại để đảm bảo đúng
                                            var unformatted = unformatPrice(
                                                oldValue);
                                            if (unformatted) {
                                                var newValue = formatPrice(
                                                    unformatted);
                                                if (oldValue !== newValue) {
                                                    self.value = newValue;
                                                    // Tính lại vị trí cursor sau khi format
                                                    var oldLength = oldValue.length;
                                                    var newLength = newValue.length;
                                                    var diff = newLength -
                                                    oldLength;
                                                    var newCursorPos = Math.min(
                                                        cursorPos + diff,
                                                        newLength);
                                                    self.setSelectionRange(
                                                        newCursorPos,
                                                        newCursorPos);
                                                }
                                            }

                                            // Tính toán và hiển thị tổng giá PO ngay lập tức
                                            calculateTotalPORealTime(rowid);
                                        }, 300);
                                    } else {
                                        // Tính toán ngay cả khi đang nhập dấu chấm
                                        calculateTotalPORealTime(rowid);
                                    }
                                });

                                // Focus vào input để có thể nhập ngay
                                setTimeout(function() {
                                    $(elem).focus().select();
                                }, 10);
                            }
                        },
                        unformat: function(cellvalue, options, cell) {
                            return unformatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'total_po_unit_price',
                        index: 'total_po_unit_price',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'delivery_time',
                        index: 'delivery_time',
                        width: 180,
                        editable: false
                    },
                    {
                        name: 'com_percent',
                        index: 'com_percent',
                        width: 120,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                                var value = $(elem).val();
                                if (value) {
                                    // Chỉ format nếu giá trị chưa được format
                                    var unformatted = unformatPrice(value);
                                    if (unformatted !== value) {
                                        $(elem).val(formatPrice(unformatted));
                                    } else {
                                        $(elem).val(formatPrice(value));
                                    }
                                }

                                // Format real-time trong lúc nhập
                                var formatTimeout;
                                var $input = $(elem);
                                $input.on('input', function() {
                                    var self = this;
                                    clearTimeout(formatTimeout);
                                    // Chỉ format nếu không phải đang nhập dấu chấm ở cuối
                                    var value = this.value;
                                    if (value && !value.endsWith('.')) {
                                        formatTimeout = setTimeout(function() {
                                            var cursorPos = self.selectionStart;
                                            var oldValue = self.value;
                                            // Unformat trước, sau đó format lại để đảm bảo đúng
                                            var unformatted = unformatPrice(
                                                oldValue);
                                            if (unformatted) {
                                                var newValue = formatPrice(
                                                    unformatted);
                                                if (oldValue !== newValue) {
                                                    self.value = newValue;
                                                    // Tính lại vị trí cursor sau khi format
                                                    var oldLength = oldValue.length;
                                                    var newLength = newValue.length;
                                                    var diff = newLength -
                                                    oldLength;
                                                    var newCursorPos = Math.min(
                                                        cursorPos + diff,
                                                        newLength);
                                                    self.setSelectionRange(
                                                        newCursorPos,
                                                        newCursorPos);
                                                }
                                            }
                                        }, 300);
                                    }
                                });

                                // Focus vào input để có thể nhập ngay
                                setTimeout(function() {
                                    $(elem).focus().select();
                                }, 10);
                            }
                        },
                        unformat: function(cellvalue, options, cell) {
                            return unformatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'com_vnd',
                        index: 'com_vnd',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                                var value = $(elem).val();
                                if (value) {
                                    // Chỉ format nếu giá trị chưa được format
                                    var unformatted = unformatPrice(value);
                                    if (unformatted !== value) {
                                        $(elem).val(formatPrice(unformatted));
                                    } else {
                                        $(elem).val(formatPrice(value));
                                    }
                                }

                                // Format real-time trong lúc nhập
                                var formatTimeout;
                                var $input = $(elem);
                                $input.on('input', function() {
                                    var self = this;
                                    clearTimeout(formatTimeout);
                                    // Chỉ format nếu không phải đang nhập dấu chấm ở cuối
                                    var value = this.value;
                                    if (value && !value.endsWith('.')) {
                                        formatTimeout = setTimeout(function() {
                                            var cursorPos = self.selectionStart;
                                            var oldValue = self.value;
                                            // Unformat trước, sau đó format lại để đảm bảo đúng
                                            var unformatted = unformatPrice(
                                                oldValue);
                                            if (unformatted) {
                                                var newValue = formatPrice(
                                                    unformatted);
                                                if (oldValue !== newValue) {
                                                    self.value = newValue;
                                                    // Tính lại vị trí cursor sau khi format
                                                    var oldLength = oldValue.length;
                                                    var newLength = newValue.length;
                                                    var diff = newLength -
                                                    oldLength;
                                                    var newCursorPos = Math.min(
                                                        cursorPos + diff,
                                                        newLength);
                                                    self.setSelectionRange(
                                                        newCursorPos,
                                                        newCursorPos);
                                                }
                                            }
                                        }, 300);
                                    }
                                });

                                // Focus vào input để có thể nhập ngay
                                setTimeout(function() {
                                    $(elem).focus().select();
                                }, 10);
                            }
                        },
                        unformat: function(cellvalue, options, cell) {
                            return unformatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'total_com',
                        index: 'total_com',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'sale_note',
                        index: 'sale_note',
                        width: 320,
                        editable: true,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    }
                ],
                rowNum: 10,
                rowList: [10, 20, 30, 50, 100],
                pager: '#details-pager',
                sortname: 'no',
                viewrecords: true,
                sortorder: "asc",
                caption: "",
                height: 'auto',
                autowidth: false,
                shrinkToFit: false,
                editurl: 'clientArray',
                cellEdit: true,
                cellsubmit: 'clientArray',
                beforeSaveCell: function(rowid, cellname, value, iRow, iCol) {
                    // Unformat các trường số trước khi save
                    var priceFields = ['customer_order_quantity', 'po_unit_price', 'com_percent',
                        'com_vnd'
                    ];
                    if (priceFields.indexOf(cellname) !== -1 && value) {
                        var unformattedValue = unformatPrice(String(value));
                        // Đảm bảo giá trị là số hợp lệ
                        if (unformattedValue && !isNaN(parseFloat(unformattedValue))) {
                            return unformattedValue;
                        }
                    }
                    return value;
                },
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                    // Dùng flag để tránh recursive calls
                    if (window._calculatingCells) {
                        return;
                    }

                    // Chỉ tính toán cho các cell cần thiết
                    var calculationFields = ['customer_order_quantity', 'po_unit_price', 'com_percent',
                        'com_vnd'
                    ];
                    if (calculationFields.indexOf(name) === -1) {
                        return; // Không cần tính toán cho các cell khác
                    }

                    // Delay để đảm bảo cell đã được save xong hoàn toàn
                    setTimeout(function() {
                        // Kiểm tra lại flag
                        if (window._calculatingCells) {
                            return;
                        }

                        // Delay thêm một chút để đảm bảo input đã blur hoàn toàn
                        setTimeout(function() {
                            if (!window._calculatingCells) {
                                calculateAndSetCells(rowid, name, val);
                            }
                        }, 200);
                    }, 200);

                    function calculateAndSetCells(rowid, name, savedValue) {
                        // Set flag để prevent recursive
                        if (window._calculatingCells) {
                            return;
                        }
                        window._calculatingCells = true;

                        try {
                            // Lấy colModel trước (cần cho updateCellDirectly)
                            var colModel = $("#details-grid").jqGrid('getGridParam', 'colModel');

                            // Auto-calculate totals: Tổng đơn giá PO = Số lượng khách đặt × Đơn giá PO
                            if (name === 'customer_order_quantity' || name === 'po_unit_price') {
                                // Lấy giá trị từ DOM trực tiếp thay vì getRowData để tránh đứng
                                var qty, price;

                                // Lấy customer_order_quantity
                                if (name === 'customer_order_quantity') {
                                    // Vừa save customer_order_quantity, dùng giá trị vừa save (đã unformat trong beforeSaveCell)
                                    qty = parseFloat(String(savedValue)) || 0;

                                    // Lấy po_unit_price từ DOM hoặc gridData
                                    var priceCell = getCellValueDirectly(rowid, 'po_unit_price',
                                        colModel);
                                    price = parseFloat(unformatPrice(String(priceCell))) || 0;
                                } else if (name === 'po_unit_price') {
                                    // Vừa save po_unit_price, dùng giá trị vừa save (đã unformat trong beforeSaveCell)
                                    price = parseFloat(String(savedValue)) || 0;

                                    // Lấy customer_order_quantity từ DOM hoặc gridData
                                    var qtyCell = getCellValueDirectly(rowid, 'customer_order_quantity',
                                        colModel);
                                    qty = parseFloat(unformatPrice(String(qtyCell))) || 0;
                                }

                                // Tính tổng: số lượng khách đặt × đơn giá PO
                                var total = qty * price;

                                // Chỉ hiển thị nếu cả 2 giá trị đều có và > 0
                                var formattedTotal = '';
                                if (qty > 0 && price > 0) {
                                    formattedTotal = formatPrice(total);
                                }

                                // Update trực tiếp vào DOM thay vì dùng setCell/setRowData để tránh trigger event
                                updateCellDirectly(rowid, 'total_po_unit_price', formattedTotal,
                                    colModel);

                                // Cập nhật internal data của grid mà không trigger event
                                var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                                if (gridData && gridData.length > 0) {
                                    for (var i = 0; i < gridData.length; i++) {
                                        if (gridData[i] && (String(gridData[i].id) === String(rowid) ||
                                                gridData[i].id === rowid)) {
                                            gridData[i].total_po_unit_price = formattedTotal;
                                            break;
                                        }
                                    }
                                }
                            }

                            if (name === 'com_percent') {
                                var percent = parseFloat(String(savedValue)) || 0;

                                // Lấy total_po_unit_price từ DOM thay vì rowData
                                var totalCell = getCellValueDirectly(rowid, 'total_po_unit_price',
                                    colModel);
                                var total = parseFloat(unformatPrice(String(totalCell))) || 0;

                                if (total > 0 && percent > 0) {
                                    // Tính COM VND = Tổng đơn giá PO * (COM % / 100)
                                    // Ví dụ: 2,500,000 * (5 / 100) = 125,000
                                    var comVnd = (total * percent) / 100;
                                    var formattedComVnd = formatPrice(comVnd);

                                    updateCellDirectly(rowid, 'com_vnd', formattedComVnd, colModel);
                                    updateCellDirectly(rowid, 'total_com', formattedComVnd, colModel);

                                    // Cập nhật internal data
                                    var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                                    if (gridData && gridData.length > 0) {
                                        for (var i = 0; i < gridData.length; i++) {
                                            if (gridData[i] && (String(gridData[i].id) === String(
                                                    rowid) || gridData[i].id === rowid)) {
                                                gridData[i].com_vnd = formattedComVnd;
                                                gridData[i].total_com = formattedComVnd;
                                                break;
                                            }
                                        }
                                    }
                                } else {
                                    updateCellDirectly(rowid, 'com_vnd', '', colModel);
                                    updateCellDirectly(rowid, 'total_com', '', colModel);

                                    // Cập nhật internal data
                                    var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                                    if (gridData && gridData.length > 0) {
                                        for (var i = 0; i < gridData.length; i++) {
                                            if (gridData[i] && (String(gridData[i].id) === String(
                                                    rowid) || gridData[i].id === rowid)) {
                                                gridData[i].com_vnd = '';
                                                gridData[i].total_com = '';
                                                break;
                                            }
                                        }
                                    }
                                }
                            }

                            if (name === 'com_vnd') {
                                var comVnd = parseFloat(String(savedValue)) || 0;

                                if (comVnd > 0) {
                                    // Nếu COM VND có giá trị thì lấy giá trị đó làm Tổng COM luôn
                                    var formattedComVnd = formatPrice(comVnd);
                                    updateCellDirectly(rowid, 'total_com', formattedComVnd, colModel);

                                    // Cập nhật internal data
                                    var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                                    if (gridData && gridData.length > 0) {
                                        for (var i = 0; i < gridData.length; i++) {
                                            if (gridData[i] && (String(gridData[i].id) === String(
                                                    rowid) || gridData[i].id === rowid)) {
                                                gridData[i].total_com = formattedComVnd;
                                                break;
                                            }
                                        }
                                    }
                                } else {
                                    // Nếu COM VND bị xóa (0 hoặc rỗng), tính lại từ COM % nếu có
                                    var percentCell = getCellValueDirectly(rowid, 'com_percent',
                                        colModel);
                                    var percent = parseFloat(unformatPrice(String(percentCell))) || 0;

                                    if (percent > 0) {
                                        // Có COM %, tính lại từ COM %
                                        var totalCell = getCellValueDirectly(rowid,
                                            'total_po_unit_price', colModel);
                                        var total = parseFloat(unformatPrice(String(totalCell))) || 0;

                                        if (total > 0) {
                                            // Tính COM VND = Tổng đơn giá PO * (COM % / 100)
                                            var calculatedComVnd = (total * percent) / 100;
                                            var formattedComVnd = formatPrice(calculatedComVnd);

                                            // Update cả COM VND và Tổng COM
                                            updateCellDirectly(rowid, 'com_vnd', formattedComVnd,
                                                colModel);
                                            updateCellDirectly(rowid, 'total_com', formattedComVnd,
                                                colModel);

                                            // Cập nhật internal data
                                            var gridData = $("#details-grid").jqGrid('getGridParam',
                                                'data');
                                            if (gridData && gridData.length > 0) {
                                                for (var i = 0; i < gridData.length; i++) {
                                                    if (gridData[i] && (String(gridData[i].id) ===
                                                            String(rowid) || gridData[i].id === rowid
                                                            )) {
                                                        gridData[i].com_vnd = formattedComVnd;
                                                        gridData[i].total_com = formattedComVnd;
                                                        break;
                                                    }
                                                }
                                            }
                                        } else {
                                            // Không có Tổng đơn giá PO, clear cả COM VND và Tổng COM
                                            updateCellDirectly(rowid, 'com_vnd', '', colModel);
                                            updateCellDirectly(rowid, 'total_com', '', colModel);

                                            var gridData = $("#details-grid").jqGrid('getGridParam',
                                                'data');
                                            if (gridData && gridData.length > 0) {
                                                for (var i = 0; i < gridData.length; i++) {
                                                    if (gridData[i] && (String(gridData[i].id) ===
                                                            String(rowid) || gridData[i].id === rowid
                                                            )) {
                                                        gridData[i].com_vnd = '';
                                                        gridData[i].total_com = '';
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                    } else {
                                        // Không có COM %, clear Tổng COM
                                        updateCellDirectly(rowid, 'total_com', '', colModel);

                                        var gridData = $("#details-grid").jqGrid('getGridParam',
                                        'data');
                                        if (gridData && gridData.length > 0) {
                                            for (var i = 0; i < gridData.length; i++) {
                                                if (gridData[i] && (String(gridData[i].id) === String(
                                                        rowid) || gridData[i].id === rowid)) {
                                                    gridData[i].total_com = '';
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        } finally {
                            // Reset flag
                            window._calculatingCells = false;
                            
                            // Gọi addTotalRow sau khi tính toán xong (với delay để đảm bảo DOM đã update)
                            setTimeout(function() {
                                if (!_addingTotalRow) {
                                    addTotalRow();
                                }
                            }, 100);
                        }
                    }
                }
            });

            // Flag để tránh gọi addTotalRow nhiều lần
            var _addingTotalRow = false;
            var _addTotalRowTimeout = null;

            // Function để thêm row tổng cộng
            function addTotalRow() {
                // Tránh gọi nhiều lần đồng thời
                if (_addingTotalRow) {
                    return;
                }

                // Clear timeout cũ nếu có
                if (_addTotalRowTimeout) {
                    clearTimeout(_addTotalRowTimeout);
                }

                // Debounce: chỉ thực hiện sau 150ms
                _addTotalRowTimeout = setTimeout(function() {
                    _addingTotalRow = true;

                    try {
                        // Xóa row tổng cộng cũ nếu có
                        $('#details-grid').find('tr.jqgrow.total-row').remove();

                        // Lấy data từ gridData một lần duy nhất để tránh gọi getRowData nhiều lần
                        var gridData = $('#details-grid').jqGrid('getGridParam', 'data');
                        var allRowIds = $('#details-grid').jqGrid('getDataIDs');
                        
                        if (!allRowIds || allRowIds.length === 0) {
                            _addingTotalRow = false;
                            return;
                        }

                        var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
                        if (!colModel) {
                            _addingTotalRow = false;
                            return;
                        }
                        
                        var totalSum = 0;
                        var displayColumnName = 'total_po_unit_price'; // Cột tổng đơn giá PO

                        // Tính tổng từ cột total_po_unit_price
                        // Ưu tiên lấy từ gridData để tránh gọi getRowData/getCellValueDirectly nhiều lần
                        if (gridData && gridData.length > 0) {
                            gridData.forEach(function(rowData) {
                                if (!rowData || !rowData.id) return;
                                
                                var rowId = String(rowData.id);
                                
                                // Bỏ qua row tổng cộng nếu có
                                if (rowId.indexOf('total') !== -1) {
                                    return;
                                }

                                var value = 0;

                                // Ưu tiên lấy từ gridData
                                if (rowData.total_po_unit_price !== undefined && rowData.total_po_unit_price !== null && rowData.total_po_unit_price !== '') {
                                    value = parseFloat(unformatPrice(String(rowData.total_po_unit_price))) || 0;
                                }

                                // Nếu không có, thử tính từ customer_order_quantity và po_unit_price
                                if ((!value || value === 0)) {
                                    var quantity = parseFloat(unformatPrice(String(rowData.customer_order_quantity || 0))) || 0;
                                    var unitPrice = parseFloat(unformatPrice(String(rowData.po_unit_price || 0))) || 0;
                                    value = quantity * unitPrice;
                                }

                                if (!isNaN(value) && value > 0) {
                                    totalSum += value;
                                }
                            });
                        }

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
                            var baseStyle =
                                'border-left: none !important; border-right: none !important; border-top: none !important; border-bottom: none !important; font-size: 16px !important;';

                            if (col.name === displayColumnName) {
                                // Cột total_po_unit_price - hiển thị tổng đã format
                                $cell.attr('style', baseStyle +
                                    ' text-align: right !important; font-weight: bold !important;'
                                    );
                                if (totalSum > 0) {
                                    $cell.text(formatPrice(totalSum));
                                } else {
                                    $cell.text('0');
                                }
                            } else if (currentVisibleIndex === middleIndex && col.name !==
                                displayColumnName) {
                                // Cột giữa - hiển thị "Tổng cộng" (chỉ nếu không phải cột total_po_unit_price)
                                $cell.attr('style', baseStyle +
                                    ' text-align: center !important; font-weight: bold !important;'
                                    );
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
                            try {
                                var rowId = $totalRow.attr('id');
                                if (rowId) {
                                    $('#details-grid').jqGrid('setRowData', rowId, null);
                                }
                                $totalRow.removeClass('ui-state-highlight ui-state-hover');
                            } catch (e) {
                                // Ignore error
                            }
                        }, 100);
                    } finally {
                        _addingTotalRow = false;
                    }
                }, 150);
            }

            // Flag để debounce addTotalRow
            var _addTotalRowPending = false;
            var _addTotalRowPendingTimeout = null;

            // Cập nhật lại row tổng cộng khi có thay đổi
            $(document).on('jqGridAfterInsertRow', '#details-grid', function() {
                // Chỉ gọi nếu không đang tính toán
                if (!window._calculatingCells && !_addingTotalRow) {
                    // Debounce: chỉ gọi sau 300ms
                    if (_addTotalRowPendingTimeout) {
                        clearTimeout(_addTotalRowPendingTimeout);
                    }
                    _addTotalRowPendingTimeout = setTimeout(function() {
                        if (!window._calculatingCells && !_addingTotalRow) {
                            addTotalRow();
                        }
                    }, 300);
                }
            });

            // Cập nhật lại row tổng cộng sau khi save cell
            $(document).on('jqGridAfterSaveCell', '#details-grid', function(e, rowid, name, val, iRow, iCol) {
                // Chỉ gọi nếu không đang tính toán và không phải các field được tính tự động
                if (!window._calculatingCells && !_addingTotalRow && name !== 'total_po_unit_price' && name !== 'com_vnd' && name !== 'total_com') {
                    // Debounce: chỉ gọi sau 300ms để đảm bảo tất cả tính toán đã xong
                    if (_addTotalRowPendingTimeout) {
                        clearTimeout(_addTotalRowPendingTimeout);
                    }
                    _addTotalRowPendingTimeout = setTimeout(function() {
                        if (!window._calculatingCells && !_addingTotalRow) {
                            addTotalRow();
                        }
                    }, 300);
                }
            });

            // Prevent click và edit trên row tổng cộng
            $(document).on('click',
                '#details-grid tbody tr.total-row, #details-grid tbody tr[data-total-row="true"]',
                function(e) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(this).removeClass('ui-state-highlight ui-state-hover');
                    return false;
                });

            $(document).on('dblclick',
                '#details-grid tbody tr.total-row, #details-grid tbody tr[data-total-row="true"]',
                function(e) {
                    e.stopPropagation();
                    e.preventDefault();
                    return false;
                });

            // Prevent edit cell trên row tổng cộng
            $(document).on('mousedown',
                '#details-grid tbody tr.total-row td, #details-grid tbody tr[data-total-row="true"] td',
                function(e) {
                    e.stopPropagation();
                    e.preventDefault();
                    return false;
                });

            // Initialize commission slips grid
            $("#commission-slips-grid").jqGrid({
                datatype: "local",
                colNames: ['No', '', 'Số phiếu', 'Ngày lập', 'Người liên hệ', 'Tên người nhận',
                    'Số tài khoản', 'Ngân hàng', 'COM % theo GTHĐ', 'COM VND theo GTHĐ',
                    'COM nâng khống VNĐ', 'Tổng Số tiền COM', 'Ghi chú', 'Trạng thái'
                ],
                colModel: [{
                        name: 'no',
                        index: 'no',
                        width: 60,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return options.rowId.replace('slip_', '');
                        },
                        sortable: false
                    },
                    {
                        name: 'checkbox',
                        index: 'checkbox',
                        width: 60,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return '<input type="checkbox" class="form-check-input slip-checkbox" data-rowid="' +
                                options.rowId + '">';
                        },
                        sortable: false
                    },
                    {
                        name: 'slip_number',
                        index: 'slip_number',
                        width: 150,
                        editable: false,
                        formatter: function(cellvalue, options, rowObject) {
                            if (!cellvalue || cellvalue === '') {
                                var rowNum = parseInt(options.rowId.replace('slip_', ''));
                                var poNumber = $('input[name="purchase_order[po_number]"]').val() ||
                                    'PO';
                                return poNumber + '_COM_' + rowNum;
                            }
                            return cellvalue;
                        }
                    },
                    {
                        name: 'created_date',
                        index: 'created_date',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'contact_person',
                        index: 'contact_person',
                        width: 180,
                        editable: true,
                        edittype: 'custom',
                        editoptions: {
                            custom_element: function(value, options) {
                                var rowid = options.rowId;
                                var $select = $(
                                    '<select class="form-control form-select contact-select-' +
                                    rowid + '" style="width:100%"></select>');
                                $select.attr('id', options.rowId + '_contact_person');
                                $select.append('<option value="">--Chọn người liên hệ--</option>');
                                return $select[0];
                            },
                            custom_value: function(elem, operation, value) {
                                if (operation === 'get') {
                                    return $(elem).val();
                                } else if (operation === 'set') {
                                    $(elem).val(value);
                                }
                            }
                        },
                        formatter: function(cellvalue, options, rowObject) {
                            // Ưu tiên hiển thị tên từ rowObject
                            if (rowObject.contact_person_name) {
                                return rowObject.contact_person_name;
                            }
                            // Nếu có ID nhưng chưa có tên, thử load từ customer
                            if (cellvalue && !isNaN(cellvalue)) {
                                var customerId = $customerSelect.val();
                                if (customerId) {
                                    var contactName = '';
                                    $.ajax({
                                        url: '{{ route('cms.customer.get-contacts', ':id') }}'
                                            .replace(':id', customerId),
                                        method: 'GET',
                                        async: false,
                                        success: function(contacts) {
                                            if (Array.isArray(contacts)) {
                                                var contact = contacts.find(function(
                                                c) {
                                                    return c.id == cellvalue;
                                                });
                                                if (contact) {
                                                    contactName = contact.fullname ||
                                                    '';
                                                    // Lưu vào rowObject để lần sau không cần load lại
                                                    rowObject.contact_person_name =
                                                        contactName;
                                                }
                                            }
                                        }
                                    });
                                    if (contactName) {
                                        return contactName;
                                    }
                                }
                            }
                            return cellvalue || '';
                        },
                        unformat: function(cellvalue, options, cell) {
                            // Khi lấy giá trị để save, trả về ID từ rowObject
                            var rowData = $("#commission-slips-grid").jqGrid('getRowData', options
                                .rowId);
                            return rowData.contact_person || cellvalue || '';
                        }
                    },
                    {
                        name: 'recipient_name',
                        index: 'recipient_name',
                        width: 180,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'account_number',
                        index: 'account_number',
                        width: 180,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'bank',
                        index: 'bank',
                        width: 180,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'com_percent_by_contract_value',
                        index: 'com_percent_by_contract_value',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/,
                                '');
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'com_vnd_by_contract_value',
                        index: 'com_vnd_by_contract_value',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/,
                                '');
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'com_inflated_vnd',
                        index: 'com_inflated_vnd',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            var num = parseFloat(cellvalue);
                            if (isNaN(num)) return cellvalue;
                            return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/,
                                '');
                        },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'total_com_amount',
                        index: 'total_com_amount',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                                // Khi bắt đầu edit, hiển thị giá trị unformatted
                                var rowid = $(elem).closest('tr').attr('id');
                                var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                                var currentValue = rowData.total_com_amount || '';
                                if (currentValue) {
                                    var unformattedValue = unformatPrice(currentValue);
                                    $(elem).val(unformattedValue);
                                }
                            }
                        },
                        formatter: function(cellvalue, options, rowObject) {
                            if (cellvalue == null || cellvalue === '') return '';
                            return formatPrice(cellvalue);
                        },
                        unformat: function(cellvalue, options, cell) {
                            // Trả về giá trị unformatted khi edit
                            return unformatPrice(cellvalue);
                        }
                    },
                    {
                        name: 'note',
                        index: 'note',
                        width: 250,
                        editable: true,
                        edittype: 'textarea',
                        editoptions: {
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'status',
                        index: 'status',
                        width: 120,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    }
                ],
                rowNum: 10,
                rowList: [10, 20, 30, 50, 100],
                pager: '#commission-slips-pager',
                sortname: 'no',
                viewrecords: true,
                sortorder: "asc",
                caption: "",
                height: 'auto',
                autowidth: false,
                shrinkToFit: false,
                multiselect: true,
                editurl: 'clientArray',
                cellEdit: true,
                cellsubmit: 'clientArray',
                afterEditCell: function(rowid, cellname, value, iRow, iCol) {
                    // Khởi tạo select2 cho contact_person
                    if (cellname === 'contact_person') {
                        setTimeout(function() {
                            var $select = $('.contact-select-' + rowid);
                            if ($select.length) {
                                var customerId = $customerSelect.val();
                                // Đảm bảo select không bị disable
                                $select.prop('disabled', false);

                                if (customerId) {
                                    // Khởi tạo select2
                                    $select.select2({
                                        theme: 'bootstrap-5',
                                        placeholder: '--Chọn người liên hệ--',
                                        allowClear: true,
                                        dropdownParent: $('body'),
                                        ajax: {
                                            url: '{{ route('cms.customer.get-contacts', ':id') }}'
                                                .replace(':id', customerId),
                                            method: 'GET',
                                            dataType: 'json',
                                            delay: 250,
                                            processResults: function(data) {
                                                var results = [];
                                                if (Array.isArray(data)) {
                                                    data.forEach(function(contact) {
                                                        results.push({
                                                            id: contact
                                                                .id,
                                                            text: contact
                                                                .fullname ||
                                                                '',
                                                            fullname: contact
                                                                .fullname ||
                                                                '',
                                                            account_number: contact
                                                                .account_number ||
                                                                '',
                                                            bank: contact
                                                                .bank ||
                                                                ''
                                                        });
                                                    });
                                                }
                                                return {
                                                    results: results
                                                };
                                            },
                                            cache: true
                                        }
                                    });

                                    // Xử lý khi chọn contact
                                    $select.on('select2:select', function(e) {
                                        var data = e.params.data;
                                        if (data && data.id) {
                                            // Đóng cell edit mode trước
                                            try {
                                                $("#commission-slips-grid").jqGrid(
                                                    'restoreCell', iRow, iCol);
                                            } catch (e) {
                                                // Ignore error
                                            }

                                            // Lưu vào grid - lưu ID vào contact_person và tên vào contact_person_name
                                            var rowData = $("#commission-slips-grid")
                                                .jqGrid('getRowData', rowid);
                                            rowData.contact_person = data.id;
                                            rowData.contact_person_name = data
                                                .fullname || '';

                                            // Set rowData với cả ID và tên
                                            $("#commission-slips-grid").jqGrid(
                                                'setRowData', rowid, rowData);

                                            // Set cell value là ID, formatter sẽ hiển thị tên
                                            setTimeout(function() {
                                                $("#commission-slips-grid")
                                                    .jqGrid('setCell', rowid,
                                                        'contact_person', data
                                                        .id, '', '', false);

                                                // Tự động fill các trường
                                                $("#commission-slips-grid")
                                                    .jqGrid('setCell', rowid,
                                                        'recipient_name', data
                                                        .fullname || '');
                                                $("#commission-slips-grid")
                                                    .jqGrid('setCell', rowid,
                                                        'account_number', data
                                                        .account_number || '');
                                                $("#commission-slips-grid")
                                                    .jqGrid('setCell', rowid,
                                                        'bank', data.bank || ''
                                                        );
                                            }, 100);
                                        }
                                    });

                                    // Xử lý khi clear
                                    $select.on('select2:clear', function() {
                                        // Đóng cell edit mode trước
                                        try {
                                            $("#commission-slips-grid").jqGrid(
                                                'restoreCell', iRow, iCol);
                                        } catch (e) {
                                            // Ignore error
                                        }

                                        var rowData = $("#commission-slips-grid")
                                            .jqGrid('getRowData', rowid);
                                        rowData.contact_person = '';
                                        rowData.contact_person_name = '';
                                        $("#commission-slips-grid").jqGrid('setRowData',
                                            rowid, rowData);

                                        setTimeout(function() {
                                            $("#commission-slips-grid").jqGrid(
                                                'setCell', rowid,
                                                'contact_person', '');
                                            $("#commission-slips-grid").jqGrid(
                                                'setCell', rowid,
                                                'recipient_name', '');
                                            $("#commission-slips-grid").jqGrid(
                                                'setCell', rowid,
                                                'account_number', '');
                                            $("#commission-slips-grid").jqGrid(
                                                'setCell', rowid, 'bank', ''
                                                );
                                        }, 100);
                                    });
                                } else {
                                    // Nếu chưa chọn customer, vẫn khởi tạo select2 nhưng disable
                                    $select.prop('disabled', true);
                                    $select.empty().append(
                                        '<option value="">Vui lòng chọn khách hàng trước</option>'
                                        );
                                    $select.select2({
                                        theme: 'bootstrap-5',
                                        placeholder: 'Vui lòng chọn khách hàng trước',
                                        dropdownParent: $('body')
                                    });
                                }
                            }
                        }, 200);
                    }
                },
                beforeSaveCell: function(rowid, cellname, value, iRow, iCol) {
                    // Lấy giá trị từ select2 nếu là contact_person
                    if (cellname === 'contact_person') {
                        var $select = $('.contact-select-' + rowid);
                        if ($select.length && $select.data('select2')) {
                            // Trả về ID để lưu, formatter sẽ hiển thị tên
                            return $select.val() || '';
                        }
                        // Nếu không có select2, lấy từ rowData
                        var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                        return rowData.contact_person || value || '';
                    }
                    // Unformat giá trị số trước khi lưu (cho total_com_amount - không tính toán, chỉ lưu giá trị nhập vào)
                    if (cellname === 'total_com_amount') {
                        var unformattedValue = unformatPrice(value);
                        if (unformattedValue && !isNaN(parseFloat(unformattedValue))) {
                            return unformattedValue;
                        }
                        return value === '' || value === null ? '' : value;
                    }
                    return value;
                },
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                    // Cleanup select2 sau khi save
                    if (name === 'contact_person') {
                        var $select = $('.contact-select-' + rowid);
                        if ($select.length && $select.data('select2')) {
                            $select.select2('destroy');
                        }

                        // Refresh cell để formatter hiển thị tên
                        var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                        if (rowData.contact_person_name) {
                            // Set cell value lại để trigger formatter
                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'contact_person',
                                rowData.contact_person, '', '', false);
                        }
                    }

                    // Chỉ tự động tính toán total_com_amount khi chỉnh sửa các trường khác (không phải total_com_amount)
                    // Nếu người dùng chỉnh sửa total_com_amount trực tiếp, không tính toán
                    if (name !== 'total_com_amount') {
                        var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                        if (name === 'com_percent_by_contract_value' || name ===
                            'com_vnd_by_contract_value' || name === 'com_inflated_vnd') {
                            var percent = parseFloat(rowData.com_percent_by_contract_value) || 0;
                            var vnd = parseFloat(rowData.com_vnd_by_contract_value) || 0;
                            var inflated = parseFloat(rowData.com_inflated_vnd) || 0;
                            var total = vnd + inflated;
                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'total_com_amount', total >
                                0 ? total : '');
                        }
                    } else {
                        // Khi chỉnh sửa total_com_amount, format lại giá trị
                        var unformattedValue = unformatPrice(val);
                        if (unformattedValue && !isNaN(parseFloat(unformattedValue))) {
                            var formattedValue = formatPrice(unformattedValue);
                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'total_com_amount', formattedValue);
                        }
                    }
                }
            });

            // Add action buttons to pagers
            setTimeout(function() {
                var slipBtnGroup = $('<div class="btn-group">' +
                    '<button type="button" class="btn btn-sm btn-primary" id="btn-add-slip">' +
                    '<i class="ti ti-plus"></i> @lang('Thêm')</button>' +
                    '<button type="button" class="btn btn-sm btn-secondary" id="btn-copy-slip">' +
                    '<i class="ti ti-copy"></i> @lang('Copy')</button>' +
                    '<button type="button" class="btn btn-sm btn-warning" id="btn-edit-slip">' +
                    '<i class="ti ti-edit"></i> @lang('Sửa')</button>' +
                    '<button type="button" class="btn btn-sm btn-danger" id="btn-delete-slip">' +
                    '<i class="ti ti-trash"></i> @lang('Xóa')</button>' +
                    '<button type="button" class="btn btn-sm btn-info" id="btn-skip-slip">' +
                    '<i class="ti ti-power"></i> @lang('Bỏ qua')</button>' +
                    '<button type="button" class="btn btn-sm btn-success" id="btn-refresh-slip">' +
                    '<i class="ti ti-refresh"></i> @lang('Làm mới')</button>' +
                    '</div>');

                $('#commission-slips-pager_left').html(slipBtnGroup);
            }, 100);

            // Add first commission slip row
            addCommissionSlipRow();

            // Event handlers for commission slips
            $(document).on('click', '#btn-add-slip', function() {
                addCommissionSlipRow();
            });
            $(document).on('click', '#btn-delete-slip', function() {
                var selectedRowIds = [];
                $('.slip-checkbox:checked').each(function() {
                    selectedRowIds.push($(this).data('rowid'));
                });
                if (selectedRowIds.length > 0) {
                    if (confirm('Bạn có chắc chắn muốn xóa ' + selectedRowIds.length + ' dòng đã chọn?')) {
                        selectedRowIds.forEach(function(rowId) {
                            $("#commission-slips-grid").jqGrid('delRowData', rowId);
                        });
                    }
                } else {
                    alert('Vui lòng chọn ít nhất một dòng để xóa');
                }
            });

            function addDetailRow() {
                detailIndex++;
                var newRowId = 'row_' + detailIndex;
                var rowCount = $("#details-grid").jqGrid('getGridParam', 'records');
                var newRowData = {
                    detail_code: '',
                    quote_request_detail_id: '',
                    quote_request_detail_code: '',
                    inter_id: '',
                    quote_request_id: '',
                    quote_request_code: '',
                    product_description: '',
                    invoice_name_sales: '',
                    brand_id: '',
                    brand_name: '',
                    origin: '',
                    unit: '',
                    quoted_quantity: 0,
                    customer_order_quantity: 0,
                    currency: '',
                    net_unit_price: 0,
                    total_net_unit_price: 0,
                    po_unit_price: '',
                    total_po_unit_price: '',
                    delivery_time: '',
                    com_percent: '',
                    com_vnd: '',
                    total_com: '',
                    sale_note: ''
                };
                $("#details-grid").jqGrid('addRowData', newRowId, newRowData);
            }

            function addCommissionSlipRow() {
                commissionSlipIndex++;
                var newRowId = 'slip_' + commissionSlipIndex;
                var poNumber = $('input[name="purchase_order[po_number]"]').val() || 'PO';
                var today = new Date();
                var day = String(today.getDate()).padStart(2, '0');
                var month = String(today.getMonth() + 1).padStart(2, '0');
                var year = today.getFullYear();
                var todayStr = day + '/' + month + '/' + year;
                var newRowData = {
                    slip_number: poNumber + '_COM_' + commissionSlipIndex,
                    created_date: todayStr,
                    contact_person: '',
                    recipient_name: '',
                    account_number: '',
                    bank: '',
                    com_percent_by_contract_value: '',
                    com_vnd_by_contract_value: '',
                    com_inflated_vnd: '',
                    total_com_amount: '',
                    note: '',
                    status: 1
                };
                $("#commission-slips-grid").jqGrid('addRowData', newRowId, newRowData);
            }

            // File upload handlers
            $('#btn-choose-customer-po-file').on('click', function() {
                $('#customer-po-file-input').click();
            });
            $('#btn-choose-nameplate-file').on('click', function() {
                $('#nameplate-file-input').click();
            });

            $('#customer-po-file-input').on('change', function(e) {
                var files = Array.from(e.target.files);
                files.forEach(function(file) {
                    if (!customerPoFilesData.some(f => f.name === file.name && f.size === file
                        .size)) {
                        customerPoFilesData.push(file);
                        customerPoFiles.push(file.name);
                    }
                });
                updateFilePreview('customer-po-files-preview', customerPoFilesData);
            });

            $('#nameplate-file-input').on('change', function(e) {
                var files = Array.from(e.target.files);
                files.forEach(function(file) {
                    if (!nameplateFilesData.some(f => f.name === file.name && f.size === file
                        .size)) {
                        nameplateFilesData.push(file);
                        nameplateFiles.push(file.name);
                    }
                });
                updateFilePreview('nameplate-files-preview', nameplateFilesData);
            });

            function updateFilePreview(containerId, filesData) {
                $('#' + containerId).html('');
                if (filesData.length === 0) {
                    $('#' + containerId).html(
                        '<div class="col-12"><small class="text-muted">Chưa có file nào được chọn</small></div>'
                        );
                    return;
                }
                filesData.forEach(function(file, index) {
                    var isImage = file.type.startsWith('image/');
                    var fileSize = (file.size / 1024).toFixed(2) + ' KB';
                    if (isImage) {
                        var reader = new FileReader();
                        reader.onload = (function(file, index, fileSize) {
                            return function(e) {
                                var previewHtml =
                                    '<div class="col-md-3 col-6 mb-3" data-file-index="' +
                                    index + '">' +
                                    '<div class="position-relative">' +
                                    '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' +
                                    index + '" style="z-index: 10;">' +
                                    '<i class="ti ti-x"></i></button>' +
                                    '<img src="' + e.target.result +
                                    '" class="img-thumbnail w-100" style="height: auto; object-fit: cover;">' +
                                    '<small class="d-block text-center mt-1">' + file.name +
                                    '</small>' +
                                    '<small class="d-block text-center text-muted">' +
                                    fileSize + '</small>' +
                                    '</div></div>';
                                $('#' + containerId).append(previewHtml);
                            };
                        })(file, index, fileSize);
                        reader.readAsDataURL(file);
                    } else {
                        var html = '<div class="col-md-3 col-6 mb-3" data-file-index="' + index + '">' +
                            '<div class="position-relative border rounded p-2">' +
                            '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' +
                            index + '" style="z-index: 10;">' +
                            '<i class="ti ti-x"></i></button>' +
                            '<div class="text-center">' +
                            '<i class="ti ti-file fs-1"></i>' +
                            '<small class="d-block mt-1 text-break">' + file.name + '</small>' +
                            '<small class="d-block text-muted">' + fileSize + '</small>' +
                            '</div></div></div>';
                        $('#' + containerId).append(html);
                    }
                });
            }

            // Form submit handler
            $('form').on('submit', function(e) {
                try {
                    // Kiểm tra bắt buộc phải có file PO khách hàng
                    if (!customerPoFilesData || customerPoFilesData.length === 0) {
                        e.preventDefault();
                        msgError('Vui lòng chọn file PO khách hàng trước khi lưu.');
                        // Scroll đến phần file PO khách hàng
                        var $btn = $('#btn-choose-customer-po-file');
                        if ($btn.length && $btn.offset()) {
                            $('html, body').animate({
                                scrollTop: $btn.offset().top - 100
                            }, 500);
                        }
                        return false;
                    }

                    // Save tất cả các cell đang edit trước khi submit
                    var editingRowId = $("#details-grid").jqGrid('getGridParam', 'editRow');
                    if (editingRowId) {
                        $("#details-grid").jqGrid('saveRow', editingRowId);
                    }

                    var editingSlipRowId = $("#commission-slips-grid").jqGrid('getGridParam', 'editRow');
                    if (editingSlipRowId) {
                        $("#commission-slips-grid").jqGrid('saveRow', editingSlipRowId);
                    }

                    // Đợi một chút để đảm bảo save xong
                    setTimeout(function() {
                        processFormSubmit(e);
                    }, 100);

                    return false; // Prevent default submit, sẽ submit sau khi process xong
                } catch (error) {
                    console.error('Error in form submit:', error);
                    e.preventDefault();
                    msgError('Có lỗi xảy ra khi xử lý form. Vui lòng thử lại.');
                    return false;
                }
            });

            function processFormSubmit(e) {
                try {
                    var details = [];

                    // Lấy data trực tiếp từ gridData thay vì getRowData để tránh đứng
                    var gridData = $("#details-grid").jqGrid('getGridParam', 'data');
                    if (gridData && gridData.length > 0) {
                        gridData.forEach(function(rowData) {
                            if (rowData && (rowData.product_description || rowData
                                .quote_request_detail_id)) {
                                // Clone object để không modify data gốc
                                var detail = $.extend({}, rowData);

                                // Đảm bảo quote_request_id, brand_id và inter_id là số hoặc rỗng
                                if (detail.quote_request_id && isNaN(detail.quote_request_id)) {
                                    detail.quote_request_id = '';
                                }
                                if (detail.brand_id && isNaN(detail.brand_id)) {
                                    detail.brand_id = '';
                                }
                                if (detail.inter_id && isNaN(detail.inter_id)) {
                                    detail.inter_id = '';
                                }

                                // Unformat các giá trị số trước khi submit
                                if (detail.po_unit_price) {
                                    detail.po_unit_price = unformatPrice(detail.po_unit_price);
                                }
                                if (detail.total_po_unit_price) {
                                    detail.total_po_unit_price = unformatPrice(detail.total_po_unit_price);
                                }
                                if (detail.total_net_unit_price) {
                                    detail.total_net_unit_price = unformatPrice(detail
                                    .total_net_unit_price);
                                }
                                if (detail.com_percent) {
                                    detail.com_percent = unformatPrice(detail.com_percent);
                                }
                                if (detail.com_vnd) {
                                    detail.com_vnd = unformatPrice(detail.com_vnd);
                                }
                                if (detail.total_com) {
                                    detail.total_com = unformatPrice(detail.total_com);
                                }

                                details.push(detail);
                            }
                        });
                    }

                    var commissionSlips = [];
                    // Lấy data từ commission slips grid
                    var slipGridData = $("#commission-slips-grid").jqGrid('getGridParam', 'data');
                    if (slipGridData && slipGridData.length > 0) {
                        slipGridData.forEach(function(rowData) {
                            if (rowData && (rowData.recipient_name || rowData.bank)) {
                                var slip = $.extend({}, rowData);

                                // Chuyển đổi created_date từ dd/mm/yyyy sang Y-m-d
                                if (slip.created_date) {
                                    var dateParts = slip.created_date.split('/');
                                    if (dateParts.length === 3) {
                                        var day = dateParts[0];
                                        var month = dateParts[1];
                                        var year = dateParts[2];
                                        slip.created_date = year + '-' + month + '-' + day;
                                    }
                                }

                                // Đảm bảo contact_person là ID (nếu có)
                                if (slip.contact_person && isNaN(slip.contact_person)) {
                                    slip.contact_person = '';
                                }

                                commissionSlips.push(slip);
                            }
                        });
                    }

                    $('input[name^="details["]').remove();
                    $('input[name^="commission_slips["]').remove();

                    details.forEach(function(detail, index) {
                        Object.keys(detail).forEach(function(key) {
                            // Bỏ qua các trường rỗng hoặc null
                            if (detail[key] !== null && detail[key] !== '' && detail[key] !==
                                undefined) {
                                var input = $('<input>').attr({
                                    type: 'hidden',
                                    name: 'details[' + index + '][' + key + ']',
                                    value: detail[key]
                                });
                                $('form').append(input);
                            }
                        });
                    });

                    commissionSlips.forEach(function(slip, index) {
                        Object.keys(slip).forEach(function(key) {
                            // Bỏ qua các trường rỗng hoặc null
                            if (slip[key] !== null && slip[key] !== '' && slip[key] !== undefined) {
                                var input = $('<input>').attr({
                                    type: 'hidden',
                                    name: 'commission_slips[' + index + '][' + key + ']',
                                    value: slip[key]
                                });
                                $('form').append(input);
                            }
                        });
                    });

                    // Submit form sau khi xử lý xong
                    $('form')[0].submit();
                } catch (error) {
                    console.error('Error processing form:', error);
                    msgError('Có lỗi xảy ra khi xử lý form. Vui lòng thử lại.');
                }
            }
        });
    </script>
@endpush
