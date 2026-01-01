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
                                $selectedCustomer = \Domains\Customer\Models\Customer::find(old('purchase_order.customer_id'));
                            @endphp
                            @if ($selectedCustomer)
                                <option value="{{ $selectedCustomer->id }}" selected>{{ $selectedCustomer->name }}</option>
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
                    <select name="purchase_order[quote_request_ids][]" id="quote-request-select" class="form-select select2-bs5"
                        data-placeholder="@lang('--Chọn Báo giá--')" multiple required>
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
                <select name="purchase_order[payment_method]" class="form-select">
                    <option value="">@lang('--Chọn Phương thức thanh toán--')</option>
                    <option value="Trả trước 100% khi đặt hàng" {{ old('purchase_order.payment_method') == 'Trả trước 100% khi đặt hàng' ? 'selected' : '' }}>Trả trước 100% khi đặt hàng</option>
                    <option value="Trả trước 50% khi đặt hàng/50% trước khi giao hàng" {{ old('purchase_order.payment_method') == 'Trả trước 50% khi đặt hàng/50% trước khi giao hàng' ? 'selected' : '' }}>Trả trước 50% khi đặt hàng/50% trước khi giao hàng</option>
                    <option value="Trả trước 30% khi đặt hàng/70% trước khi giao hàng" {{ old('purchase_order.payment_method') == 'Trả trước 30% khi đặt hàng/70% trước khi giao hàng' ? 'selected' : '' }}>Trả trước 30% khi đặt hàng/70% trước khi giao hàng</option>
                    <option value="Trả sau 100% sau 5 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 5 ngày' ? 'selected' : '' }}>Trả sau 100% sau 5 ngày</option>
                    <option value="Trả sau 100% sau 10 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 10 ngày' ? 'selected' : '' }}>Trả sau 100% sau 10 ngày</option>
                    <option value="Trả sau 100% sau 15 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 15 ngày' ? 'selected' : '' }}>Trả sau 100% sau 15 ngày</option>
                    <option value="Trả sau 100% sau 20 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 20 ngày' ? 'selected' : '' }}>Trả sau 100% sau 20 ngày</option>
                    <option value="Trả sau 100% sau 30 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 30 ngày' ? 'selected' : '' }}>Trả sau 100% sau 30 ngày</option>
                    <option value="Trả sau 100% sau 45 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 45 ngày' ? 'selected' : '' }}>Trả sau 100% sau 45 ngày</option>
                    <option value="Trả sau 100% sau 60 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 60 ngày' ? 'selected' : '' }}>Trả sau 100% sau 60 ngày</option>
                    <option value="Trả sau 100% sau 75 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 75 ngày' ? 'selected' : '' }}>Trả sau 100% sau 75 ngày</option>
                    <option value="Trả sau 100% sau 90 ngày" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 90 ngày' ? 'selected' : '' }}>Trả sau 100% sau 90 ngày</option>
                    <option value="Trả sau 100% sau 30 ngày của tháng tiếp theo" {{ old('purchase_order.payment_method') == 'Trả sau 100% sau 30 ngày của tháng tiếp theo' ? 'selected' : '' }}>Trả sau 100% sau 30 ngày của tháng tiếp theo</option>
                    <option value="Trả trước 100% trước khi giao hàng" {{ old('purchase_order.payment_method') == 'Trả trước 100% trước khi giao hàng' ? 'selected' : '' }}>Trả trước 100% trước khi giao hàng</option>
                    <option value="Tạm ứng bảo lãnh 30%/ Trả sau 70% sau 30 ngày" {{ old('purchase_order.payment_method') == 'Tạm ứng bảo lãnh 30%/ Trả sau 70% sau 30 ngày' ? 'selected' : '' }}>Tạm ứng bảo lãnh 30%/ Trả sau 70% sau 30 ngày</option>
                    <option value="Tạm ứng bảo lãnh 30%/ 70% trước khi giao hàng" {{ old('purchase_order.payment_method') == 'Tạm ứng bảo lãnh 30%/ 70% trước khi giao hàng' ? 'selected' : '' }}>Tạm ứng bảo lãnh 30%/ 70% trước khi giao hàng</option>
                    <option value="Trả sau 100% ngay sau khi nhận được hàng" {{ old('purchase_order.payment_method') == 'Trả sau 100% ngay sau khi nhận được hàng' ? 'selected' : '' }}>Trả sau 100% ngay sau khi nhận được hàng</option>
                    <option value="Tạm ứng bảo lãnh 30%/ Thanh toán 70% ngay khi bên mua nhận được bảo lãnh bên bán và trước lúc bên bán giao hàng." {{ old('purchase_order.payment_method') == 'Tạm ứng bảo lãnh 30%/ Thanh toán 70% ngay khi bên mua nhận được bảo lãnh bên bán và trước lúc bên bán giao hàng.' ? 'selected' : '' }}>Tạm ứng bảo lãnh 30%/ Thanh toán 70% ngay khi bên mua nhận được bảo lãnh bên bán và trước lúc bên bán giao hàng.</option>
                    <option value="Tạm ứng bảo lãnh 30%/Trả sau 70% sau 30 ngày/5% bảo lãnh bảo hành bởi bên bán." {{ old('purchase_order.payment_method') == 'Tạm ứng bảo lãnh 30%/Trả sau 70% sau 30 ngày/5% bảo lãnh bảo hành bởi bên bán.' ? 'selected' : '' }}>Tạm ứng bảo lãnh 30%/Trả sau 70% sau 30 ngày/5% bảo lãnh bảo hành bởi bên bán.</option>
                    <option value="Trả trước 20% khi đặt hàng/80% trước khi giao hàng" {{ old('purchase_order.payment_method') == 'Trả trước 20% khi đặt hàng/80% trước khi giao hàng' ? 'selected' : '' }}>Trả trước 20% khi đặt hàng/80% trước khi giao hàng</option>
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
        #quote-request-select + .select2-container .select2-selection__rendered {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
        }
        
        #quote-request-select + .select2-container .select2-selection__choice {
            display: inline-flex;
            margin: 2px 4px 2px 0;
            flex-shrink: 0;
        }
        
        #quote-request-select + .select2-container .select2-selection__choice__remove {
            margin-right: 4px;
        }
        
        #quote-request-select + .select2-container .select2-search--inline {
            flex-shrink: 0;
        }
        
        #quote-request-select + .select2-container .select2-search--inline .select2-search__field {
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
                    data: function (params) {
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
                    processResults: function (data) {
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
                    data: function (params) {
                        var saleId = $saleSelect.val();
                        var customerId = $customerSelect.val();
                        return {
                            q: params.term || '',
                            sale_id: saleId,
                            customer_id: customerId
                        };
                    },
                    processResults: function (data) {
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
                                    quote_request_detail_id: detail.quote_request_detail_id || '',
                                    inter_id: detail.inter_id || '',
                                    inter_name: detail.inter_name || '',
                                    quote_request_id: detail.quote_request_id || '',
                                    product_description: detail.product_description || '',
                                    invoice_name_sales: detail.invoice_name_sales || '',
                                    brand_id: detail.brand_id || '',
                                    origin: detail.origin || '',
                                    unit: detail.unit || '',
                                    quoted_quantity: detail.quoted_quantity || 0,
                                    customer_order_quantity: detail.customer_order_quantity || 0,
                                    currency: detail.currency || '',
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
            @if(old('purchase_order.quote_request_ids'))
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

            // Initialize details grid
            $("#details-grid").jqGrid({
                datatype: "local",
                colNames: ['No', 'Mã chi tiết đơn đặt hàng', 'Mã chi tiết yêu cầu báo giá', 'Inter lấy giá', 
                    'Mã yêu cầu báo giá', 'Mô tả sản phẩm', 'Tên xuất hóa đơn_Sales', 'Hãng', 'Xuất xứ', 
                    'Đơn vị tính', 'Số lượng báo giá ra', 'Số lượng khách đặt', 'Đơn vị tiền tệ', 
                    'Đơn giá PO', 'Tổng đơn giá PO', 'Thời gian giao hàng', 'COM (%)', 'COM (VND)', 
                    'Tổng COM', 'Ghi chú sale'
                ],
                colModel: [
                    {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                        var allRowIds = $("#details-grid").jqGrid('getDataIDs');
                        var rowIndex = allRowIds.indexOf(options.rowId);
                        if (rowIndex >= 0) {
                            return rowIndex + 1;
                        }
                        // Fallback: extract number from rowId
                        var match = options.rowId.match(/\d+/);
                        return match ? parseInt(match[0]) : '';
                    }, sortable: false},
                    {name: 'detail_code', index: 'detail_code', width: 160, editable: false},
                    {name: 'quote_request_detail_id', index: 'quote_request_detail_id', width: 140, editable: false},
                    {name: 'inter_id', index: 'inter_id', width: 180, editable: false, formatter: function(cellvalue, options, rowObject) {
                        // Hiển thị tên inter nếu có, nhưng lưu ID
                        if (rowObject.inter_name) {
                            return rowObject.inter_name;
                        }
                        return cellvalue || '';
                    }},
                    {name: 'quote_request_id', index: 'quote_request_id', width: 140, editable: false},
                    {name: 'product_description', index: 'product_description', width: 350, editable: false},
                    {name: 'invoice_name_sales', index: 'invoice_name_sales', width: 240, editable: true, edittype: 'textarea', editoptions: {
                        rows: 2,
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'brand_id', index: 'brand_id', width: 180, editable: false},
                    {name: 'origin', index: 'origin', width: 140, editable: false},
                    {name: 'unit', index: 'unit', width: 120, editable: false},
                    {name: 'quoted_quantity', index: 'quoted_quantity', width: 150, editable: false, align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }},
                    {name: 'customer_order_quantity', index: 'customer_order_quantity', width: 150, editable: false, align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }},
                    {name: 'currency', index: 'currency', width: 120, editable: false},
                    {name: 'po_unit_price', index: 'po_unit_price', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'total_po_unit_price', index: 'total_po_unit_price', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'delivery_time', index: 'delivery_time', width: 180, editable: false},
                    {name: 'com_percent', index: 'com_percent', width: 120, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'com_vnd', index: 'com_vnd', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'total_com', index: 'total_com', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'sale_note', index: 'sale_note', width: 320, editable: false}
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
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                    var rowData = $("#details-grid").jqGrid('getRowData', rowid);
                    // Auto-calculate totals
                    if (name === 'customer_order_quantity' || name === 'po_unit_price') {
                        var qty = parseFloat(rowData.customer_order_quantity) || 0;
                        var price = parseFloat(rowData.po_unit_price) || 0;
                        var total = qty * price;
                        $("#details-grid").jqGrid('setCell', rowid, 'total_po_unit_price', total > 0 ? total : '');
                    }
                    if (name === 'com_percent' || name === 'total_po_unit_price') {
                        var percent = parseFloat(rowData.com_percent) || 0;
                        var total = parseFloat(rowData.total_po_unit_price) || 0;
                        if (total > 0 && percent > 0) {
                            var comVnd = (total * percent) / 100;
                            $("#details-grid").jqGrid('setCell', rowid, 'com_vnd', comVnd);
                            $("#details-grid").jqGrid('setCell', rowid, 'total_com', comVnd);
                        } else {
                            $("#details-grid").jqGrid('setCell', rowid, 'com_vnd', '');
                            $("#details-grid").jqGrid('setCell', rowid, 'total_com', '');
                        }
                    }
                    if (name === 'com_vnd') {
                        var comVnd = parseFloat(rowData.com_vnd) || 0;
                        $("#details-grid").jqGrid('setCell', rowid, 'total_com', comVnd > 0 ? comVnd : '');
                    }
                }
            });

            // Initialize commission slips grid
            $("#commission-slips-grid").jqGrid({
                datatype: "local",
                colNames: ['No', '', 'Số phiếu', 'Ngày lập', 'Người liên hệ', 'Tên người nhận', 
                    'Số tài khoản', 'Ngân hàng', 'COM % theo GTHĐ', 'COM VND theo GTHĐ', 
                    'COM nâng khống VNĐ', 'Tổng Số tiền COM', 'Ghi chú', 'Trạng thái'
                ],
                colModel: [
                    {name: 'no', index: 'no', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                        return options.rowId.replace('slip_', '');
                    }, sortable: false},
                    {name: 'checkbox', index: 'checkbox', width: 60, align: 'center', formatter: function(cellvalue, options, rowObject) {
                        return '<input type="checkbox" class="form-check-input slip-checkbox" data-rowid="' + options.rowId + '">';
                    }, sortable: false},
                    {name: 'slip_number', index: 'slip_number', width: 150, editable: false, formatter: function(cellvalue, options, rowObject) {
                        if (!cellvalue || cellvalue === '') {
                            var rowNum = parseInt(options.rowId.replace('slip_', ''));
                            var poNumber = $('input[name="purchase_order[po_number]"]').val() || 'PO';
                            return poNumber + '_COM_' + rowNum;
                        }
                        return cellvalue;
                    }},
                    {name: 'created_date', index: 'created_date', width: 150, editable: true, edittype: 'text', editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'contact_person', index: 'contact_person', width: 180, editable: true, edittype: 'custom',
                    editoptions: {
                        custom_element: function(value, options) {
                            var rowid = options.rowId;
                            var $select = $('<select class="form-control form-select contact-select-' + rowid + '" style="width:100%"></select>');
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
                                    url: '{{ route('cms.customer.get-contacts', ':id') }}'.replace(':id', customerId),
                                    method: 'GET',
                                    async: false,
                                    success: function(contacts) {
                                        if (Array.isArray(contacts)) {
                                            var contact = contacts.find(function(c) { return c.id == cellvalue; });
                                            if (contact) {
                                                contactName = contact.fullname || '';
                                                // Lưu vào rowObject để lần sau không cần load lại
                                                rowObject.contact_person_name = contactName;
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
                        var rowData = $("#commission-slips-grid").jqGrid('getRowData', options.rowId);
                        return rowData.contact_person || cellvalue || '';
                    }},
                    {name: 'recipient_name', index: 'recipient_name', width: 180, editable: true, edittype: 'text', editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'account_number', index: 'account_number', width: 180, editable: true, edittype: 'text', editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'bank', index: 'bank', width: 180, editable: true, edittype: 'text', editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'com_percent_by_contract_value', index: 'com_percent_by_contract_value', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'com_vnd_by_contract_value', index: 'com_vnd_by_contract_value', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'com_inflated_vnd', index: 'com_inflated_vnd', width: 150, editable: true, edittype: 'text', align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }, editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'total_com_amount', index: 'total_com_amount', width: 150, editable: false, align: 'right', formatter: function(cellvalue, options, rowObject) {
                        if (cellvalue == null || cellvalue === '') return '';
                        var num = parseFloat(cellvalue);
                        if (isNaN(num)) return cellvalue;
                        return num % 1 === 0 ? num.toString() : num.toFixed(2).replace(/\.?0+$/, '');
                    }},
                    {name: 'note', index: 'note', width: 250, editable: true, edittype: 'textarea', editoptions: {
                        rows: 2,
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }},
                    {name: 'status', index: 'status', width: 120, editable: true, edittype: 'text', editoptions: {
                        dataInit: function(elem) {
                            $(elem).addClass('form-control');
                        }
                    }}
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
                                            url: '{{ route('cms.customer.get-contacts', ':id') }}'.replace(':id', customerId),
                                            method: 'GET',
                                            dataType: 'json',
                                            delay: 250,
                                            processResults: function(data) {
                                                var results = [];
                                                if (Array.isArray(data)) {
                                                    data.forEach(function(contact) {
                                                        results.push({
                                                            id: contact.id,
                                                            text: contact.fullname || '',
                                                            fullname: contact.fullname || '',
                                                            account_number: contact.account_number || '',
                                                            bank: contact.bank || ''
                                                        });
                                                    });
                                                }
                                                return { results: results };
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
                                                $("#commission-slips-grid").jqGrid('restoreCell', iRow, iCol);
                                            } catch(e) {
                                                // Ignore error
                                            }
                                            
                                            // Lưu vào grid - lưu ID vào contact_person và tên vào contact_person_name
                                            var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                                            rowData.contact_person = data.id;
                                            rowData.contact_person_name = data.fullname || '';
                                            
                                            // Set rowData với cả ID và tên
                                            $("#commission-slips-grid").jqGrid('setRowData', rowid, rowData);
                                            
                                            // Set cell value là ID, formatter sẽ hiển thị tên
                                            setTimeout(function() {
                                                $("#commission-slips-grid").jqGrid('setCell', rowid, 'contact_person', data.id, '', '', false);
                                                
                                                // Tự động fill các trường
                                                $("#commission-slips-grid").jqGrid('setCell', rowid, 'recipient_name', data.fullname || '');
                                                $("#commission-slips-grid").jqGrid('setCell', rowid, 'account_number', data.account_number || '');
                                                $("#commission-slips-grid").jqGrid('setCell', rowid, 'bank', data.bank || '');
                                            }, 100);
                                        }
                                    });
                                    
                                    // Xử lý khi clear
                                    $select.on('select2:clear', function() {
                                        // Đóng cell edit mode trước
                                        try {
                                            $("#commission-slips-grid").jqGrid('restoreCell', iRow, iCol);
                                        } catch(e) {
                                            // Ignore error
                                        }
                                        
                                        var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                                        rowData.contact_person = '';
                                        rowData.contact_person_name = '';
                                        $("#commission-slips-grid").jqGrid('setRowData', rowid, rowData);
                                        
                                        setTimeout(function() {
                                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'contact_person', '');
                                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'recipient_name', '');
                                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'account_number', '');
                                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'bank', '');
                                        }, 100);
                                    });
                                } else {
                                    // Nếu chưa chọn customer, vẫn khởi tạo select2 nhưng disable
                                    $select.prop('disabled', true);
                                    $select.empty().append('<option value="">Vui lòng chọn khách hàng trước</option>');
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
                            $("#commission-slips-grid").jqGrid('setCell', rowid, 'contact_person', rowData.contact_person, '', '', false);
                        }
                    }
                    
                    var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowid);
                    if (name === 'com_percent_by_contract_value' || name === 'com_vnd_by_contract_value' || name === 'com_inflated_vnd') {
                        var percent = parseFloat(rowData.com_percent_by_contract_value) || 0;
                        var vnd = parseFloat(rowData.com_vnd_by_contract_value) || 0;
                        var inflated = parseFloat(rowData.com_inflated_vnd) || 0;
                        var total = vnd + inflated;
                        $("#commission-slips-grid").jqGrid('setCell', rowid, 'total_com_amount', total > 0 ? total : '');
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
            $(document).on('click', '#btn-add-slip', function() { addCommissionSlipRow(); });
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
                    inter_id: '',
                    quote_request_id: '',
                    product_description: '',
                    invoice_name_sales: '',
                    brand_id: '',
                    origin: '',
                    unit: '',
                    quoted_quantity: 0,
                    customer_order_quantity: 0,
                    currency: '',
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
            $('#btn-choose-customer-po-file').on('click', function() { $('#customer-po-file-input').click(); });
            $('#btn-choose-nameplate-file').on('click', function() { $('#nameplate-file-input').click(); });

            $('#customer-po-file-input').on('change', function(e) {
                var files = Array.from(e.target.files);
                files.forEach(function(file) {
                    if (!customerPoFilesData.some(f => f.name === file.name && f.size === file.size)) {
                        customerPoFilesData.push(file);
                        customerPoFiles.push(file.name);
                    }
                });
                updateFilePreview('customer-po-files-preview', customerPoFilesData);
            });

            $('#nameplate-file-input').on('change', function(e) {
                var files = Array.from(e.target.files);
                files.forEach(function(file) {
                    if (!nameplateFilesData.some(f => f.name === file.name && f.size === file.size)) {
                        nameplateFilesData.push(file);
                        nameplateFiles.push(file.name);
                    }
                });
                updateFilePreview('nameplate-files-preview', nameplateFilesData);
            });

            function updateFilePreview(containerId, filesData) {
                $('#' + containerId).html('');
                if (filesData.length === 0) {
                    $('#' + containerId).html('<div class="col-12"><small class="text-muted">Chưa có file nào được chọn</small></div>');
                    return;
                }
                filesData.forEach(function(file, index) {
                    var isImage = file.type.startsWith('image/');
                    var fileSize = (file.size / 1024).toFixed(2) + ' KB';
                    if (isImage) {
                        var reader = new FileReader();
                        reader.onload = (function(file, index, fileSize) {
                            return function(e) {
                                var previewHtml = '<div class="col-md-3 col-6 mb-3" data-file-index="' + index + '">' +
                                    '<div class="position-relative">' +
                                    '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' + index + '" style="z-index: 10;">' +
                                    '<i class="ti ti-x"></i></button>' +
                                    '<img src="' + e.target.result + '" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">' +
                                    '<small class="d-block text-center mt-1">' + file.name + '</small>' +
                                    '<small class="d-block text-center text-muted">' + fileSize + '</small>' +
                                    '</div></div>';
                                $('#' + containerId).append(previewHtml);
                            };
                        })(file, index, fileSize);
                        reader.readAsDataURL(file);
                    } else {
                        var html = '<div class="col-md-3 col-6 mb-3" data-file-index="' + index + '">' +
                            '<div class="position-relative border rounded p-2">' +
                            '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' + index + '" style="z-index: 10;">' +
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
                var details = [];
                var allRowIds = $("#details-grid").jqGrid('getDataIDs');
                allRowIds.forEach(function(rowId) {
                    var rowData = $("#details-grid").jqGrid('getRowData', rowId);
                    if (rowData.product_description || rowData.quote_request_detail_id) {
                        // Đảm bảo quote_request_id, brand_id và inter_id là số hoặc rỗng
                        if (rowData.quote_request_id && isNaN(rowData.quote_request_id)) {
                            rowData.quote_request_id = '';
                        }
                        if (rowData.brand_id && isNaN(rowData.brand_id)) {
                            rowData.brand_id = '';
                        }
                        if (rowData.inter_id && isNaN(rowData.inter_id)) {
                            rowData.inter_id = '';
                        }
                        
                        details.push(rowData);
                    }
                });

                var commissionSlips = [];
                var allSlipIds = $("#commission-slips-grid").jqGrid('getDataIDs');
                allSlipIds.forEach(function(rowId) {
                    var rowData = $("#commission-slips-grid").jqGrid('getRowData', rowId);
                    if (rowData.recipient_name || rowData.bank) {
                        // Chuyển đổi created_date từ dd/mm/yyyy sang Y-m-d
                        if (rowData.created_date) {
                            var dateParts = rowData.created_date.split('/');
                            if (dateParts.length === 3) {
                                var day = dateParts[0];
                                var month = dateParts[1];
                                var year = dateParts[2];
                                rowData.created_date = year + '-' + month + '-' + day;
                            }
                        }
                        
                        // Đảm bảo contact_person là ID (nếu có)
                        if (rowData.contact_person && isNaN(rowData.contact_person)) {
                            // Lấy từ rowData gốc (đã lưu ID trong contact_person)
                            var fullRowData = $("#commission-slips-grid").jqGrid('getRowData', rowId);
                            if (fullRowData.contact_person && !isNaN(fullRowData.contact_person)) {
                                rowData.contact_person = fullRowData.contact_person;
                            } else {
                                rowData.contact_person = '';
                            }
                        }
                        
                        commissionSlips.push(rowData);
                    }
                });

                $('input[name^="details["]').remove();
                $('input[name^="commission_slips["]').remove();

                details.forEach(function(detail, index) {
                    Object.keys(detail).forEach(function(key) {
                        // Bỏ qua các trường rỗng hoặc null
                        if (detail[key] !== null && detail[key] !== '' && detail[key] !== undefined) {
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
            });
        });
    </script>
@endpush

