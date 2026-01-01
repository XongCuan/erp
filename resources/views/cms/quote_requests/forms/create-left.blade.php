<div class="col-12">
    <div class="row">
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Mã yêu cầu báo giá')</label>
                <input type="text" class="form-control" value="" readonly disabled placeholder="Mã tự động sinh">
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2 ">
                <label class="form-label">@lang('Nhân viên Sales')</label>
                @php
                    $currentAdmin = get_auth_admin();
                    $defaultSaleId = old('quote_request.sale_id');
                    $isSaleOrLeaderSale = $currentAdmin ? $currentAdmin->isSaleOrLeaderSale() : false;
                    if (!$defaultSaleId && $isSaleOrLeaderSale) {
                        $defaultSaleId = $currentAdmin->id;
                    }
                @endphp
                <x-core-select name="quote_request[sale_id]" :value="$defaultSaleId" :disabled="$isSaleOrLeaderSale">
                    <option value="">@lang('--Chọn Nhân viên Sales--')</option>
                    @foreach ($saleAdmins as $sale)
                        <option value="{{ $sale->id }}" {{ $defaultSaleId == $sale->id ? 'selected' : '' }}>
                            {{ $sale->code ?? '' }} - {{ $sale->fullname }}</option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <div class="wrap-select2">
                    <label class="form-label">@lang('Hãng') <span class="text-danger">*</span></label>
                    <select name="quote_request[brand_id]" class="form-select select2-bs5-ajax"
                        data-url="{{ route('cms.brand.get-list') }}" data-placeholder="@lang('-Chọn Hãng-')" required>
                        @if (old('quote_request.brand_id'))
                            @php
                                $selectedBrand = \Domains\Brand\Models\Brand::find(old('quote_request.brand_id'));
                            @endphp
                            @if ($selectedBrand)
                                <option value="{{ $selectedBrand->id }}" selected>{{ $selectedBrand->name }}</option>
                            @endif
                        @endif
                    </select>
                </div>
                <div class="mt-1 d-flex gap-1">
                    <a href="javascript:void(0)"
                        onclick="openPopup('{{ route('cms.brand.create') }}', 'Thêm Hãng', 'select[name=\'quote_request[brand_id]\']')"
                        class="btn btn-sm btn-link p-0">
                        <i class="ti ti-plus"></i> @lang('Thêm')
                    </a>
                    <a href="javascript:void(0)" onclick="openPopup('{{ route('cms.brand.index') }}', 'Danh sách Hãng')"
                        class="btn btn-sm btn-link p-0">
                        <i class="ti ti-list"></i> @lang('Danh sách')
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <div class=" wrap-select2">
                    <label class="form-label">@lang('Tên khách hàng') <span class="text-danger">*</span></label>
                    <select name="quote_request[customer_id]" class="form-select select2-bs5-ajax"
                        data-url="{{ route('cms.customer.get-list') }}" data-placeholder="@lang('--Chọn Tên khách hàng--')" required>
                        @if (old('quote_request.customer_id'))
                            @php
                                $selectedCustomer = \Domains\Customer\Models\Customer::find(
                                    old('quote_request.customer_id'),
                                );
                            @endphp
                            @if ($selectedCustomer)
                                <option value="{{ $selectedCustomer->id }}" selected>{{ $selectedCustomer->name }}
                                </option>
                            @endif
                        @endif
                    </select>
                </div>
                <div class="mt-1 d-flex gap-1">
                    <a href="javascript:void(0)"
                        onclick="openPopup('{{ route('cms.customer.create') }}', 'Thêm Khách hàng', 'select[name=\'quote_request[customer_id]\']')"
                        class="btn btn-sm btn-link p-0">
                        <i class="ti ti-plus"></i> @lang('Thêm')
                    </a>
                    <a href="javascript:void(0)"
                        onclick="openPopup('{{ route('cms.customer.index') }}', 'Danh sách Khách hàng')"
                        class="btn btn-sm btn-link p-0">
                        <i class="ti ti-list"></i> @lang('Danh sách')
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Trạng thái')</label>
                <x-core-select name="quote_request[status]" :value="old(
                    'quote_request.status',
                    \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value,
                )" :disabled="true">
                    @foreach (\Domains\Core\Enums\QuoteRequestStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->description() }}</option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Ngày yêu cầu')</label>
                <input type="date" class="form-control" name="quote_request[request_date]"
                    value="{{ old('quote_request.request_date', date('Y-m-d')) }}" readonly onfocus="this.blur()">
            </div>
        </div>
        @php
            $currentAdmin = get_auth_admin();
            $isSaleOrLeaderSale = $currentAdmin ? $currentAdmin->isSaleOrLeaderSale() : false;
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
        @endphp
        @if (!$isSaleOrLeaderSale)
            <div class="col-md-3 col-12">
                <div class="mb-2">
                    <label class="form-label">@lang('Phân Inter')</label>
                    <div id="brand-inters-display" class="form-control-plaintext" style="display: none;">
                        <span></span>
                    </div>
                    @if ($isAdmin)
                        <select name="inter_ids[]" id="inter-select" class="form-select select2-bs5" multiple
                            style="display: none;">
                            @foreach ($interAdmins as $admin)
                                <option value="{{ $admin->id }}">{{ $admin->code ?? '' }} - {{ $admin->fullname }}
                                </option>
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
        <div class="d-flex gap-2 align-items-center mb-2">
            <button type="button" class="btn btn-success small" id="btn-choose-file">
                <i class="ti ti-plus"></i> @lang('Chọn file...')
            </button>
            <button type="button" class="btn btn-danger small" id="btn-delete-file">
                <i class="ti ti-trash"></i> @lang('Xóa')
            </button>
            <x-core-input-checkbox name="delete_attached_files" :label="''" :value="true" />
        </div>
        <div id="attached-files-preview" class="row g-2"></div>
        <input type="file" id="file-input" name="attached_files[]" multiple style="display: none;"
            accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
    </div>
</div>

@push('libs-css')
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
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
            select2LoadData('{{ route('cms.brand.get-list') }}', 'select[name="quote_request[brand_id]"]');
            select2LoadData('{{ route('cms.customer.get-list') }}', 'select[name="quote_request[customer_id]"]');

            @if ($isAdmin)
                addSelect2('#inter-select');
            @endif

            $('input[name="quote_request[request_date]"]').on('click focus', function(e) {
                e.preventDefault();
                $(this).blur();
                return false;
            });

            $(document).on('change', 'select[name="quote_request[brand_id]"]', function() {
                var brandId = $(this).val();
                var intersDisplay = $('#brand-inters-display');
                var intersSelect = $('#inter-select');
                var statusSelect = $('select[name="quote_request[status]"]');
                var pendingStatus =
                    {{ \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value }};
                var assignedStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value }};
                var isAdmin = {{ $isAdmin ? 'true' : 'false' }};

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
                        if (isAdmin && intersSelect.length) {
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
                        '{{ route('cms.brand.get-inters', ':id') }}'.replace(':id', brandId), {},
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
                var pendingStatus =
                    {{ \Domains\Core\Enums\QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value }};
                var assignedStatus = {{ \Domains\Core\Enums\QuoteRequestStatus::INTER_ASSIGNED->value }};

                if (selectedValues && selectedValues.length > 0) {
                    statusSelect.val(assignedStatus).trigger('change');
                } else {
                    statusSelect.val(pendingStatus).trigger('change');
                }
            });

            let detailIndex = 0;
            let attachedFiles = [];
            let attachedFilesData = [];
            var isSaleOrLeaderSale = {{ $isSaleOrLeaderSale ? 'true' : 'false' }};
            var hideDetailColumns = true;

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

            // Function để thêm row tổng cộng
            function addTotalRow() {
                // Xóa row tổng cộng cũ nếu có
                $('#details-grid').find('tr.jqgrow.total-row').remove();

                var allRowIds = $('#details-grid').jqGrid('getDataIDs');
                if (allRowIds.length === 0) return;

                var colModel = $('#details-grid').jqGrid('getGridParam', 'colModel');
                var totalSum = 0;
                var displayColumnName = 'total'; // Cột tổng cộng

                // Tính tổng từ cột total
                allRowIds.forEach(function(rowId) {
                    var value = 0;
                    var grid = $('#details-grid');
                    
                    // Thử lấy từ getRowData trước
                    var rowData = grid.jqGrid('getRowData', rowId);
                    if (rowData.total !== undefined && rowData.total !== null && rowData.total !== '') {
                        value = parseFloat(unformatPrice(String(rowData.total))) || 0;
                    }
                    
                    // Nếu không có, thử tính từ quantity và unit_price
                    if ((!value || value === 0)) {
                        var quantity = parseFloat(unformatPrice(String(rowData.quantity || 0))) || 0;
                        var unitPrice = parseFloat(unformatPrice(String(rowData.unit_price || 0))) || 0;
                        value = quantity * unitPrice;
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
                        // Cột giữa - hiển thị "Tổng cộng" (chỉ nếu không phải cột total)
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

            $("#details-grid").jqGrid({
                datatype: "local",
                colNames: ['No', '', 'Mã chi tiết', 'Mã code', 'Mô tả Sale', 'Mô tả Inter', 'Số lượng',
                    'Đơn vị', 'Hãng', 'Xuất xứ', 'Đơn giá', 'Tổng cộng', 'Đơn vị tiền tệ',
                    'Thời gian giao hàng', 'Ghi chú sale', 'Ghi chú sale manager'
                ],
                colModel: [{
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
                            return '<input type="checkbox" class="form-check-input detail-checkbox" data-rowid="' +
                                options.rowId + '">';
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
                        editable: true,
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
                        editable: true,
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
                        editable: true,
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
                            value: '@foreach ($brands as $brand){{ $brand->id }}:{{ $brand->name }};@endforeach',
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
                        formatoptions: {
                            decimalPlaces: 2
                        },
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
                        formatoptions: {
                            decimalPlaces: 2
                        },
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
                        name: 'sale_manager_note',
                        index: 'sale_manager_note',
                        width: 250,
                        editable: true,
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
                autowidth: true,
                shrinkToFit: true,
                multiselect: true,
                editurl: 'clientArray',
                cellEdit: true,
                cellsubmit: 'clientArray',
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                    // Auto-calculate total
                    if (name === 'quantity' || name === 'unit_price') {
                        var rowData = $("#details-grid").jqGrid('getRowData', rowid);
                        var quantity = parseFloat(unformatPrice(rowData.quantity)) || 0;
                        var unitPrice = parseFloat(unformatPrice(rowData.unit_price)) || 0;
                        var total = quantity * unitPrice;
                        $("#details-grid").jqGrid('setCell', rowid, 'total', total);
                    }
                    // Cập nhật lại row tổng cộng sau khi save cell
                    setTimeout(function() {
                        addTotalRow();
                    }, 100);
                }
            });

            // Add action buttons to pager
            setTimeout(function() {
                var btnGroup = $('<div class="btn-group">' +
                    '<button type="button" class="btn btn-sm btn-primary" id="btn-add-detail">' +
                    '<i class="ti ti-plus"></i> @lang('Thêm')</button>' +
                    '<button type="button" class="btn btn-sm btn-secondary" id="btn-copy-detail">' +
                    '<i class="ti ti-copy"></i> @lang('Copy')</button>' +
                    '<button type="button" class="btn btn-sm btn-warning" id="btn-edit-detail">' +
                    '<i class="ti ti-edit"></i> @lang('Sửa')</button>' +
                    '<button type="button" class="btn btn-sm btn-danger" id="btn-delete-detail">' +
                    '<i class="ti ti-trash"></i> @lang('Xóa')</button>' +
                    '<button type="button" class="btn btn-sm btn-info" id="btn-skip-detail">' +
                    '<i class="ti ti-power"></i> @lang('Bỏ qua')</button>' +
                    '<button type="button" class="btn btn-sm btn-success" id="btn-refresh-detail">' +
                    '<i class="ti ti-refresh"></i> @lang('Làm mới')</button>' +
                    '</div>');

                $('#details-pager_left').html(btnGroup);
            }, 100);

            // Add first row
            addDetailRow();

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

            // Prevent edit cell trên row tổng cộng
            $(document).on('mousedown', '#details-grid tbody tr.total-row td, #details-grid tbody tr[data-total-row="true"] td', function(e) {
                e.stopPropagation();
                e.preventDefault();
                return false;
            });

            // Event handlers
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
                        // Cập nhật lại row tổng cộng sau khi xóa
                        setTimeout(function() {
                            addTotalRow();
                        }, 100);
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
                var files = Array.from(e.target.files);
                files.forEach(function(file) {
                    var exists = attachedFilesData.some(function(f) {
                        return f.name === file.name && f.size === file.size;
                    });

                    if (!exists) {
                        attachedFilesData.push(file);
                        attachedFiles.push(file.name);
                    }
                });
                updateAttachedFilesPreview();
            });

            $('#btn-delete-file').on('click', function() {
                if ($('input[name="delete_attached_files"]').is(':checked')) {
                    attachedFiles = [];
                    attachedFilesData = [];
                    $('#file-input').val('');
                    updateAttachedFilesPreview();
                }
            });

            function updateAttachedFilesPreview() {
                $('#attached-files-preview').html('');

                if (attachedFilesData.length === 0) {
                    $('#attached-files-preview').html(
                        '<div class="col-12"><small class="text-muted">Chưa có file nào được chọn</small></div>'
                    );
                    return;
                }

                var imageCount = 0;
                var totalFiles = attachedFilesData.length;

                attachedFilesData.forEach(function(file, index) {
                    var isImage = file.type.startsWith('image/');
                    var fileSize = (file.size / 1024).toFixed(2) + ' KB';

                    if (isImage) {
                        imageCount++;
                        var reader = new FileReader();
                        reader.onload = (function(file, index, fileSize) {
                            return function(e) {
                                var previewHtml =
                                    '<div class="col-md-3 col-6 mb-2" data-file-index="' +
                                    index + '">' +
                                    '<div class="position-relative">' +
                                    '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' +
                                    index + '" style="z-index: 10;">' +
                                    '<i class="ti ti-x"></i>' +
                                    '</button>' +
                                    '<img src="' + e.target.result +
                                    '" class="img-thumbnail w-100" style="height: auto; object-fit: cover;">' +
                                    '<small class="d-block text-center mt-1">' + file.name +
                                    '</small>' +
                                    '<small class="d-block text-center text-muted">' +
                                    fileSize + '</small>' +
                                    '</div>' +
                                    '</div>';
                                $('#attached-files-preview').append(previewHtml);

                                if (imageCount === totalFiles) {}
                            };
                        })(file, index, fileSize);
                        reader.readAsDataURL(file);
                    } else {
                        var fileIcon = getFileIcon(file.name);
                        var html = '<div class="col-md-3 col-6 mb-2" data-file-index="' + index + '">' +
                            '<div class="position-relative border rounded p-2">' +
                            '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file-btn" data-index="' +
                            index + '" style="z-index: 10;">' +
                            '<i class="ti ti-x"></i>' +
                            '</button>' +
                            '<div class="text-center">' +
                            '<i class="' + fileIcon + ' fs-1"></i>' +
                            '<small class="d-block mt-1 text-break">' + file.name + '</small>' +
                            '<small class="d-block text-muted">' + fileSize + '</small>' +
                            '</div>' +
                            '</div>' +
                            '</div>';
                        $('#attached-files-preview').append(html);
                    }
                });
            }

            function getFileIcon(fileName) {
                var ext = fileName.split('.').pop().toLowerCase();
                var iconMap = {
                    'pdf': 'ti ti-file-type-pdf',
                    'doc': 'ti ti-file-type-doc',
                    'docx': 'ti ti-file-type-doc',
                    'xls': 'ti ti-file-type-xls',
                    'xlsx': 'ti ti-file-type-xls',
                    'txt': 'ti ti-file-type-txt',
                    'zip': 'ti ti-file-type-zip',
                    'rar': 'ti ti-file-type-zip'
                };
                return iconMap[ext] || 'ti ti-file';
            }

            $(document).on('click', '.remove-file-btn', function() {
                var index = parseInt($(this).data('index'));
                attachedFilesData.splice(index, 1);
                attachedFiles.splice(index, 1);

                attachedFilesData = attachedFilesData.map(function(file, newIndex) {
                    return file;
                });
                attachedFiles = attachedFiles.map(function(fileName, newIndex) {
                    return fileName;
                });

                updateAttachedFilesPreview();

                var newInput = $('<input>').attr({
                    type: 'file',
                    id: 'file-input',
                    name: 'attached_files[]',
                    multiple: true,
                    style: 'display: none;',
                    accept: 'image/*,.pdf,.doc,.docx,.xls,.xlsx'
                });
                $('#file-input').replaceWith(newInput);

                $('#file-input').on('change', function(e) {
                    var files = Array.from(e.target.files);
                    files.forEach(function(file) {
                        var exists = attachedFilesData.some(function(f) {
                            return f.name === file.name && f.size === file.size;
                        });

                        if (!exists) {
                            attachedFilesData.push(file);
                            attachedFiles.push(file.name);
                        }
                    });
                    updateAttachedFilesPreview();
                });
            });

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

            });

            $(document).on('click', function(e) {
                var $target = $(e.target);
                if (!$target.closest('#details-grid').length &&
                    !$target.closest('.ui-jqgrid').length &&
                    !$target.closest('#details-pager').length) {
                    var $editingInput = $('#details-grid').find(
                        'input.editable:focus, input[type="text"]:focus, textarea:focus');
                    if ($editingInput.length > 0) {
                        $editingInput.blur();
                    }
                }
            });
        });
    </script>
@endpush
