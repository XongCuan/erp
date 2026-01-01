<div class="col-12">
    @php
        $currentAdmin = get_auth_admin();
        $isSaleOrLeaderSale = $currentAdmin ? $currentAdmin->isSaleOrLeaderSale() : false;
        $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
        $isInterOrLeaderInter = $currentAdmin ? $currentAdmin->isInterOrLeaderInter() : false;
        $isLeaderSale = $currentAdmin && $currentAdmin->role === \Domains\Core\Enums\AdminRole::LEADER_SALE;
        // SALE thường không được phân Inter, Leader Sale và Admin có quyền phân khi chưa có Inter
        $canAssignInter = $isAdmin || $isLeaderSale;
    @endphp
    <div class="row">
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Mã yêu cầu báo giá')</label>
                <input type="text" class="form-control" value="{{ $quoteRequest->code }}" readonly>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Nhân viên Sales')</label>
                <x-core-select name="quote_request[sale_id]" :value="old('quote_request.sale_id', $quoteRequest->sale_id)" :disabled="$isInterOrLeaderInter">
                    <option value="">@lang('--Chọn Nhân viên Sales--')</option>
                    @foreach ($saleAdmins as $sale)
                        <option value="{{ $sale->id }}" {{ old('quote_request.sale_id', $quoteRequest->sale_id) == $sale->id ? 'selected' : '' }}>
                            {{ $sale->code ?? '' }} - {{ $sale->fullname }}
                        </option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Hãng')</label>
                <select name="quote_request[brand_id]" class="form-select select2-bs5-ajax" data-url="{{ route('cms.brand.get-list') }}" data-placeholder="@lang('-Chọn Hãng-')" {{ $isInterOrLeaderInter ? 'disabled' : '' }}>
                    @if($quoteRequest->brand_id)
                        <option value="{{ $quoteRequest->brand_id }}" selected>{{ $quoteRequest->brand->name }}</option>
                    @endif
                </select>
                @if(!$isInterOrLeaderInter)
                <div class="mt-1 d-flex gap-1">
                    <a href="javascript:void(0)" onclick="openPopup('{{ route('cms.brand.create') }}', 'Thêm Hãng', 'select[name=\'quote_request[brand_id]\']')" class="btn btn-sm btn-link p-0">
                        <i class="ti ti-plus"></i> @lang('Thêm')
                    </a>
                    <a href="javascript:void(0)" onclick="openPopup('{{ route('cms.brand.index') }}', 'Danh sách Hãng')" class="btn btn-sm btn-link p-0">
                        <i class="ti ti-list"></i> @lang('Danh sách')
                    </a>
                </div>
                @endif
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Tên khách hàng')</label>
                <select name="quote_request[customer_id]" class="form-select select2-bs5-ajax" data-url="{{ route('cms.customer.get-list') }}" data-placeholder="@lang('--Chọn Tên khách hàng--')" {{ $isInterOrLeaderInter ? 'disabled' : '' }}>
                    @if($quoteRequest->customer_id)
                        <option value="{{ $quoteRequest->customer_id }}" selected>{{ $quoteRequest->customer->name }}</option>
                    @endif
                </select>
                @if(!$isInterOrLeaderInter)
                <div class="mt-1 d-flex gap-1">
                    <a href="javascript:void(0)" onclick="openPopup('{{ route('cms.customer.create') }}', 'Thêm Khách hàng', 'select[name=\'quote_request[customer_id]\']')" class="btn btn-sm btn-link p-0">
                        <i class="ti ti-plus"></i> @lang('Thêm')
                    </a>
                    <a href="javascript:void(0)" onclick="openPopup('{{ route('cms.customer.index') }}', 'Danh sách Khách hàng')" class="btn btn-sm btn-link p-0">
                        <i class="ti ti-list"></i> @lang('Danh sách')
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Trạng thái')</label>
                <x-core-select name="quote_request[status]" :value="old('quote_request.status', $quoteRequest->status?->value)" :disabled="$isInterOrLeaderInter">
                    @foreach (\Domains\Core\Enums\QuoteRequestStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ old('quote_request.status', $quoteRequest->status?->value) == $status->value ? 'selected' : '' }}>
                            {{ $status->description() }}
                        </option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Ngày yêu cầu')</label>
                <x-core-input type="date" name="quote_request[request_date]" :value="old('quote_request.request_date', $quoteRequest->request_date?->format('Y-m-d'))" :disabled="$isInterOrLeaderInter" />
            </div>
        </div>
        @php
            // Chỉ chặn SALE thường, các role khác (Leader Sale, Admin, Inter, ...) vẫn xem được cột Phân Inter
            $isSaleOnly = $currentAdmin && $currentAdmin->role === \Domains\Core\Enums\AdminRole::SALE;
        @endphp
        @if(!$isSaleOnly)
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Phân Inter')</label>
                <div id="brand-inters-display" class="form-control-plaintext" style="display: none;">
                    <span></span>
                </div>
                @if($canAssignInter)
                <select name="inter_ids[]" id="inter-select" class="form-select select2-bs5" multiple style="display: none;">
                    @foreach ($interAdmins as $admin)
                        <option value="{{ $admin->id }}" {{ in_array($admin->id, old('inter_ids', $selectedInterIds)) ? 'selected' : '' }}>{{ $admin->code ?? '' }} - {{ $admin->fullname }}</option>
                    @endforeach
                </select>
                @endif
            </div>
        </div>
        @endif
    </div>

    <div class="mt-3">
        <span class="form-label">@lang('Chi tiết yêu cầu báo giá')</span>
        <div class="">
            <div class="ui-jqgrid-view table-responsive">
                <table id="details-grid"></table>
                <div id="details-pager"></div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <label class="form-label">@lang('File đính kèm')</label>
        <div class="d-flex gap-2 align-items-center">
            <button type="button" class="btn btn-success small" id="btn-choose-file">
                <i class="ti ti-plus"></i> @lang('Chọn file...')
            </button>
            <button type="button" class="btn btn-danger small" id="btn-delete-file">
                <i class="ti ti-trash"></i> @lang('Xóa')
            </button>
            <x-core-input-checkbox name="delete_attached_files" :label="''" :value="true" />
            <div id="attached-files-list" class="ms-2">
                @if($quoteRequest->attached_files && is_array($quoteRequest->attached_files))
                    @foreach($quoteRequest->attached_files as $file)
                        <span class="badge bg-info me-1">{{ $file }}</span>
                    @endforeach
                @endif
            </div>
        </div>
        <input type="file" id="file-input" multiple style="display: none;">
    </div>
</div>

@push('libs-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/css/ui.jqgrid.min.css">
    <link href="{{ asset('/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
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
                'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top + ',resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no'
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
            select2LoadData('{{ route('cms.brand.get-list') }}', 'select[name="quote_request[brand_id]"]');
            select2LoadData('{{ route('cms.customer.get-list') }}', 'select[name="quote_request[customer_id]"]');
            
            @if($canAssignInter)
                addSelect2('#inter-select');
            @endif
            
            var currentBrandId = $('select[name="quote_request[brand_id]"]').val();
            if (currentBrandId) {
                var intersDisplay = $('#brand-inters-display');
                var intersSelect = $('#inter-select');
                var statusSelect = $('select[name="quote_request[status]"]');
                var pendingStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value }};
                var assignedStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value }};
                var canAssignInter = {{ $canAssignInter ? 'true' : 'false' }};
                
                AjaxLibrary.get(
                    '{{ route('cms.brand.get-inters', ':id') }}'.replace(':id', currentBrandId),
                    {},
                    function(response) {
                        var inters = response.inters || [];
                        if (inters && inters.length > 0) {
                            var intersList = inters.map(function(inter) {
                                return inter.code + ' - ' + inter.fullname;
                            }).join(', ');
                            intersDisplay.find('span').text(intersList);
                            intersDisplay.show();
                            if (intersSelect.length) {
                                intersSelect.hide();
                                intersSelect.closest('.mb-2').find('.select2-container').hide();
                            }
                        } else {
                            if (canAssignInter && intersSelect.length) {
                                intersDisplay.hide();
                                intersSelect.show();
                                intersSelect.closest('.mb-2').find('.select2-container').show();
                            } else {
                                intersDisplay.hide();
                                if (intersSelect.length) {
                                    intersSelect.hide();
                                    intersSelect.closest('.mb-2').find('.select2-container').hide();
                                }
                            }
                        }
                    },
                    function() {
                        intersDisplay.hide();
                        if (intersSelect.length) {
                            intersSelect.hide();
                        }
                    }
                );
            }
            
            $(document).on('change', 'select[name="quote_request[brand_id]"]', function() {
                var brandId = $(this).val();
                var intersDisplay = $('#brand-inters-display');
                var intersSelect = $('#inter-select');
                var statusSelect = $('select[name="quote_request[status]"]');
                var pendingStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value }};
                var assignedStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value }};
                var canAssignInter = {{ $canAssignInter ? 'true' : 'false' }};
                
                function updateIntersDisplay(inters) {
                    if (inters && inters.length > 0) {
                        statusSelect.val(assignedStatus).trigger('change');
                        var intersList = inters.map(function(inter) {
                            return inter.code + ' - ' + inter.fullname;
                        }).join(', ');
                        intersDisplay.find('span').text(intersList);
                        intersDisplay.show();
                        if (intersSelect.length) {
                            intersSelect.hide();
                            intersSelect.val(null).trigger('change');
                            intersSelect.closest('.mb-2').find('.select2-container').hide();
                        }
                    } else {
                        statusSelect.val(pendingStatus).trigger('change');
                        if (canAssignInter && intersSelect.length) {
                            intersDisplay.hide();
                            intersSelect.show();
                            intersSelect.val(null).trigger('change');
                            intersSelect.closest('.mb-2').find('.select2-container').show();
                        } else {
                            intersDisplay.hide();
                            if (intersSelect.length) {
                                intersSelect.hide();
                                intersSelect.closest('.mb-2').find('.select2-container').hide();
                            }
                        }
                    }
                }
                
                if (brandId) {
                    AjaxLibrary.get(
                        '{{ route('cms.brand.get-inters', ':id') }}'.replace(':id', brandId),
                        {},
                        function(response) {
                            updateIntersDisplay(response.inters || []);
                        },
                        function() {
                            intersDisplay.hide();
                            if (intersSelect.length) {
                                intersSelect.hide();
                            }
                        }
                    );
                } else {
                    statusSelect.val(pendingStatus).trigger('change');
                    intersDisplay.hide();
                    if (intersSelect.length) {
                        intersSelect.hide();
                        intersSelect.val(null).trigger('change');
                    }
                }
            });
            
            $(document).on('change', '#inter-select', function() {
                var selectedValues = $(this).val();
                var statusSelect = $('select[name="quote_request[status]"]');
                var pendingStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value }};
                var assignedStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value }};
                
                if (selectedValues && selectedValues.length > 0) {
                    statusSelect.val(assignedStatus).trigger('change');
                } else {
                    statusSelect.val(pendingStatus).trigger('change');
                }
            });
            
            let detailIndex = {{ $quoteRequest->details->count() > 0 ? $quoteRequest->details->count() : 0 }};
            let attachedFiles = @json($quoteRequest->attached_files ?? []);
            var isSaleOrLeaderSale = {{ $isSaleOrLeaderSale ? 'true' : 'false' }};
            var isInterOrLeaderInter = {{ $isInterOrLeaderInter ? 'true' : 'false' }};
            var hideDetailColumns = false;

            $("#details-grid").jqGrid({
                datatype: "local",
                colNames: ['No', '', 'Mã chi tiết', 'Mã code', 'Mô tả Sale', 'Mô tả Inter', 'Số lượng', 'Đơn vị', 'Hãng', 'Xuất xứ', 'Đơn giá', 'Tổng cộng', 'Đơn vị tiền tệ', 'Thời gian giao hàng', 'Ghi chú sale', 'Ghi chú sale manager'],
                colModel: [
                    {
                        name: 'no',
                        index: 'no',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return options.rowId.replace('row_', '');
                        },
                        sortable: false
                    },
                    {
                        name: 'checkbox',
                        index: 'checkbox',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return '<input type="checkbox" class="form-check-input detail-checkbox" data-rowid="' + options.rowId + '">';
                        },
                        sortable: false
                    },
                    {
                        name: 'detail_code',
                        index: 'detail_code',
                        width: 180,
                        editable: false,
                        edittype: 'text'
                    },
                    {
                        name: 'code',
                        index: 'code',
                        width: 180,
                        editable: !isInterOrLeaderInter,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'sale_description',
                        index: 'sale_description',
                        width: 300,
                        editable: !isInterOrLeaderInter,
                        edittype: 'textarea',
                        editoptions: { 
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'inter_description',
                        index: 'inter_description',
                        width: 300,
                        editable: true,
                        edittype: 'textarea',
                        editoptions: { 
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'quantity',
                        index: 'quantity',
                        width: 120,
                        editable: !isInterOrLeaderInter,
                        edittype: 'text',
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
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'unit',
                        index: 'unit',
                        width: 120,
                        editable: !isInterOrLeaderInter,
                        edittype: 'select',
                        editoptions: {
                            value: '@foreach ($units as $unit){{ $unit->name }}:{{ $unit->name }};@endforeach',
                            dataInit: function(elem) {
                                $(elem).addClass('form-select');
                                // Chuẩn hoá option rỗng thành 1 option placeholder duy nhất và đưa lên đầu
                                var $select = $(elem);
                                var $options = $select.find('option');
                                var $firstEmpty = null;

                                $options.each(function() {
                                    var $opt = $(this);
                                    if ($opt.val() === '') {
                                        if (!$firstEmpty) {
                                            $firstEmpty = $opt;
                                            $opt.text(@json(__('--Chọn Đơn vị--')));
                                        } else {
                                            $opt.remove();
                                        }
                                    }
                                });

                                if ($firstEmpty) {
                                    $firstEmpty.detach();
                                    $select.prepend($firstEmpty);
                                }
                            }
                        }
                    },
                    {
                        name: 'brand_id',
                        index: 'brand_id',
                        width: 180,
                        editable: true,
                        edittype: 'select',
                        editoptions: {
                            value: '@foreach($brands as $brand){{ $brand->id }}:{{ $brand->name }};@endforeach',
                            dataInit: function(elem) {
                                $(elem).addClass('form-select');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'origin',
                        index: 'origin',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'unit_price',
                        index: 'unit_price',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        align: 'right',
                        formatter: 'number',
                        formatoptions: { decimalPlaces: 2 },
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'total',
                        index: 'total',
                        width: 150,
                        editable: false,
                        align: 'right',
                        formatter: 'number',
                        formatoptions: { decimalPlaces: 2 },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'currency',
                        index: 'currency',
                        width: 120,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'delivery_time',
                        index: 'delivery_time',
                        width: 180,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
                    },
                    {
                        name: 'sale_note',
                        index: 'sale_note',
                        width: 250,
                        editable: !isInterOrLeaderInter,
                        edittype: 'textarea',
                        editoptions: { 
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        }
                    },
                    {
                        name: 'sale_manager_note',
                        index: 'sale_manager_note',
                        width: 250,
                        editable: !isInterOrLeaderInter,
                        edittype: 'textarea',
                        editoptions: { 
                            rows: 2,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                        hidden: hideDetailColumns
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
                multiselect: false,
                editurl: 'clientArray',
                cellEdit: true,
                cellsubmit: 'clientArray',
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                    if (name === 'quantity' || name === 'unit_price') {
                        var rowData = $("#details-grid").jqGrid('getRowData', rowid);
                        var quantity = parseFloat(rowData.quantity) || 0;
                        var unitPrice = parseFloat(rowData.unit_price) || 0;
                        var total = quantity * unitPrice;
                        $("#details-grid").jqGrid('setCell', rowid, 'total', total);
                    }
                }
            });

            // Remove overlay if exists
            $('.ui-widget-overlay, .jqgrid-overlay').remove();
            
            // Use MutationObserver to remove overlay when it's added
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if ($(node).hasClass('ui-widget-overlay') || $(node).hasClass('jqgrid-overlay')) {
                                $(node).remove();
                            }
                            $(node).find('.ui-widget-overlay, .jqgrid-overlay').remove();
                        }
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });

            // Load existing details
            @if($quoteRequest->details->count() > 0)
                @foreach($quoteRequest->details as $index => $detail)
                    detailIndex++;
                    var rowId = 'row_{{ $index + 1 }}';
                    var rowData = {
                        detail_code: '{{ $detail->detail_code }}',
                        code: '{{ $detail->code }}',
                        sale_description: '{{ addslashes($detail->sale_description) }}',
                        inter_description: '{{ addslashes($detail->inter_description) }}',
                        quantity: {{ $detail->quantity }},
                        unit: '{{ $detail->unit }}',
                        brand_id: '{{ $detail->brand_id }}',
                        origin: '{{ $detail->origin }}',
                        unit_price: {{ $detail->unit_price }},
                        total: {{ $detail->total }},
                        currency: '{{ $detail->currency }}',
                        delivery_time: '{{ $detail->delivery_time }}',
                        sale_note: '{{ addslashes($detail->sale_note) }}',
                        sale_manager_note: '{{ addslashes($detail->sale_manager_note) }}'
                    };
                    $("#details-grid").jqGrid('addRowData', rowId, rowData);
                @endforeach
            @else
                addDetailRow();
            @endif

            // Add action buttons to pager
            setTimeout(function() {
                var btnGroup = $('<div class="btn-group">');
                if (!isInterOrLeaderInter) {
                    btnGroup.append('<button type="button" class="btn btn-sm btn-primary" id="btn-add-detail">' +
                        '<i class="ti ti-plus"></i> @lang("Thêm")</button>');
                    btnGroup.append('<button type="button" class="btn btn-sm btn-secondary" id="btn-copy-detail">' +
                        '<i class="ti ti-copy"></i> @lang("Copy")</button>');
                    btnGroup.append('<button type="button" class="btn btn-sm btn-danger" id="btn-delete-detail">' +
                        '<i class="ti ti-trash"></i> @lang("Xóa")</button>');
                }
                btnGroup.append('<button type="button" class="btn btn-sm btn-warning" id="btn-edit-detail">' +
                    '<i class="ti ti-edit"></i> @lang("Sửa")</button>');
                if (!isInterOrLeaderInter) {
                    btnGroup.append('<button type="button" class="btn btn-sm btn-info" id="btn-skip-detail">' +
                        '<i class="ti ti-power"></i> @lang("Bỏ qua")</button>');
                }
                btnGroup.append('<button type="button" class="btn btn-sm btn-success" id="btn-refresh-detail">' +
                    '<i class="ti ti-refresh"></i> @lang("Làm mới")</button>');
                
                $('#details-pager_left').html(btnGroup);
            }, 100);

            // Event handlers (same as create-left)
            $(document).on('click', '#btn-add-detail', function() {
                addDetailRow();
            });

            $(document).on('click', '#btn-copy-detail', function() {
                var selectedRowIds = [];
                $('.detail-checkbox:checked').each(function() {
                    selectedRowIds.push($(this).data('rowid'));
                });

                if (selectedRowIds.length > 0) {
                    selectedRowIds.forEach(function(rowId) {
                        var rowData = $("#details-grid").jqGrid('getRowData', rowId);
                        detailIndex++;
                        var newRowId = 'row_' + detailIndex;
                        var rowCount = $("#details-grid").jqGrid('getGridParam', 'records');
                        var tempCode = 'ENQ' + String(rowCount + 1).padStart(5, '0');
                        rowData.detail_code = tempCode + '_' + (rowCount + 1);
                        $("#details-grid").jqGrid('addRowData', newRowId, rowData);
                    });
                } else {
                    alert('Vui lòng chọn ít nhất một dòng để copy');
                }
            });

            $(document).on('click', '#btn-delete-detail', function() {
                var selectedRowIds = [];
                $('.detail-checkbox:checked').each(function() {
                    selectedRowIds.push($(this).data('rowid'));
                });

                if (selectedRowIds.length > 0) {
                    if (confirm('Bạn có chắc chắn muốn xóa ' + selectedRowIds.length + ' dòng đã chọn?')) {
                        selectedRowIds.forEach(function(rowId) {
                            $("#details-grid").jqGrid('delRowData', rowId);
                        });
                    }
                } else {
                    alert('Vui lòng chọn ít nhất một dòng để xóa');
                }
            });

            $(document).on('click', '#btn-skip-detail', function() {
                $('.detail-checkbox').prop('checked', false);
            });

            $(document).on('click', '#btn-refresh-detail', function() {
                $("#details-grid").jqGrid('setGridParam', {
                    datatype: 'local'
                }).trigger('reloadGrid');
            });

            function addDetailRow() {
                detailIndex++;
                var newRowId = 'row_' + detailIndex;
                var rowCount = $("#details-grid").jqGrid('getGridParam', 'records');
                var tempCode = 'ENQ' + String(rowCount + 1).padStart(5, '0');
                var detailCode = tempCode + '_' + (rowCount + 1);
                var newRowData = {
                    detail_code: detailCode,
                    code: '',
                    sale_description: '',
                    inter_description: '',
                    quantity: 0,
                    unit: '',
                    brand_id: '',
                    origin: '',
                    unit_price: 0,
                    total: 0,
                    currency: '',
                    delivery_time: '',
                    sale_note: '',
                    sale_manager_note: ''
                };
                $("#details-grid").jqGrid('addRowData', newRowId, newRowData);
            }

            $('#btn-choose-file').on('click', function() {
                $('#file-input').click();
            });

            $('#file-input').on('change', function(e) {
                var files = e.target.files;
                for (var i = 0; i < files.length; i++) {
                    attachedFiles.push(files[i].name);
                }
                updateAttachedFilesList();
            });

            $('#btn-delete-file').on('click', function() {
                if ($('input[name="delete_attached_files"]').is(':checked')) {
                    attachedFiles = [];
                    updateAttachedFilesList();
                }
            });

            function updateAttachedFilesList() {
                var html = '';
                attachedFiles.forEach(function(fileName) {
                    html += '<span class="badge bg-info me-1">' + fileName + '</span>';
                });
                $('#attached-files-list').html(html);
            }

            $('form').on('submit', function(e) {
                var details = [];
                var allRowIds = $("#details-grid").jqGrid('getDataIDs');

                $('input[name^="details["]').remove();

                allRowIds.forEach(function(rowId) {
                    var rowData = $("#details-grid").jqGrid('getRowData', rowId);
                    if (rowData.code || rowData.sale_description) {
                        details.push({
                            detail_code: rowData.detail_code || '',
                            code: rowData.code || '',
                            sale_description: rowData.sale_description || '',
                            inter_description: rowData.inter_description || '',
                            quantity: parseFloat(rowData.quantity) || 0,
                            unit: rowData.unit || '',
                            brand_id: rowData.brand_id || '',
                            origin: rowData.origin || '',
                            unit_price: parseFloat(rowData.unit_price) || 0,
                            total: parseFloat(rowData.total) || 0,
                            currency: rowData.currency || '',
                            delivery_time: rowData.delivery_time || '',
                            sale_note: rowData.sale_note || '',
                            sale_manager_note: rowData.sale_manager_note || ''
                        });
                    }
                });

                details.forEach(function(detail, index) {
                    Object.keys(detail).forEach(function(key) {
                        var input = $('<input>').attr({
                            type: 'hidden',
                            name: 'details[' + index + '][' + key + ']',
                            value: detail[key]
                        });
                        $('form').append(input);
                    });
                });

                if (attachedFiles.length > 0) {
                    var filesInput = $('<input>').attr({
                        type: 'hidden',
                        name: 'quote_request[attached_files]',
                        value: JSON.stringify(attachedFiles)
                    });
                    $('form').append(filesInput);
                }
            });

            $(document).on('click', function(e) {
                var $target = $(e.target);
                if (!$target.closest('#details-grid').length && 
                    !$target.closest('.ui-jqgrid').length &&
                    !$target.closest('#details-pager').length) {
                    var $editingInput = $('#details-grid').find('input.editable:focus, input[type="text"]:focus, textarea:focus');
                    if ($editingInput.length > 0) {
                        $editingInput.blur();
                    }
                }
            });
        });
    </script>
@endpush

