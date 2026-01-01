<div class="col-12">
    <div class="row">
        <!-- Row 1: Mã khách hàng (rộng), Loại khách hàng, Tên khách hàng* (rộng) -->
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Mã khách hàng')</label>
                <input type="text" class="form-control" value="{{ $customer->code }}" readonly>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label required">@lang('Loại khách hàng')</label>
                <x-core-select name="customer[type]" :value="old('customer.type', $customer->type?->value)" :required="true">
                    <option value="">@lang('--Chọn Loại khách hàng--')</option>
                    @foreach (\Domains\Core\Enums\CustomerType::cases() as $type)
                        <option value="{{ $type->value }}"
                            {{ old('customer.type', $customer->type?->value) == $type->value ? 'selected' : '' }}>
                            {{ $type->description() }}</option>
                    @endforeach
                </x-core-select>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="mb-2">
                <label class="form-label required">@lang('Tên khách hàng')</label>
                <x-core-input name="customer[name]" :value="old('customer.name', $customer->name)" :required="true" />
            </div>
        </div>

        <!-- Row 2: Tên viết tắt* (rộng), Địa chỉ (rộng) -->
        <div class="col-md-6 col-12">
            <div class="mb-2">
                <label class="form-label required">@lang('Tên viết tắt')</label>
                <x-core-input name="customer[short_name]" :value="old('customer.short_name', $customer->short_name)" :required="true" maxlength="18"
                    :placeholder="@trans('Không vượt quá 18 ký tự')" />
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Địa chỉ')</label>
                <x-core-input name="customer[address]" :value="old('customer.address', $customer->address)" />
            </div>
        </div>

        <!-- Row 3: Người liên hệ, Chức vụ, Mã số thuế (rộng) -->
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Người liên hệ')</label>
                <x-core-input name="customer[contact_person]" :value="old('customer.contact_person', $customer->contact_person)" />
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Chức vụ')</label>
                <x-core-input name="customer[position]" :value="old('customer.position', $customer->position)" />
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Mã số thuế')</label>
                <x-core-input name="customer[tax_code]" :value="old('customer.tax_code', $customer->tax_code)" />
            </div>
        </div>

        <!-- Row 4: Số điện thoại*, Email*, Phương thức thanh toán (rộng) -->
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label required">@lang('Số điện thoại')</label>
                <x-core-input-phone name="customer[phone]" :value="old('customer.phone', $customer->phone)" :required="true" />
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="mb-2">
                <label class="form-label required">@lang('Email')</label>
                <x-core-input-email name="customer[email]" :value="old('customer.email', $customer->email)" :required="true" />
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="mb-2">
                <label class="form-label">@lang('Phương thức thanh toán')</label>
                @php
                    $paymentMethods = $paymentMethods ?? collect();
                    $currentPaymentMethod = old('customer.payment_method', $customer->payment_method);
                @endphp
                <select name="customer[payment_method]" class="form-select">
                    <option value="">@lang('--Chọn Phương thức thanh toán--')</option>
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->name }}" {{ $currentPaymentMethod == $method->name ? 'selected' : '' }}>
                            {{ $method->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        @if ($customer->sale)
            <div class="col-md-6 col-12">
                <div class="mb-2 mt-3">
                    <span class="form-label">@lang('Thuộc Sale'): <strong> &nbsp; {{ $customer->sale->code ?? '' }} -
                            {{ $customer->sale->fullname }} ({{ $customer->sale->role->description() }})</strong></span>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-3">
        <span class="form-label">@lang('Liên hệ')</span>
        <div class="">
            <div class="ui-jqgrid-view table-responsive">
                <table id="contacts-grid"></table>
                <div id="contacts-pager"></div>
            </div>
        </div>
    </div>
</div>

@push('libs-css')
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/css/ui.jqgrid.min.css">
@endpush

@push('libs-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/js/i18n/grid.locale-vi.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/free-jqgrid/4.15.5/jquery.jqgrid.min.js"></script>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            let contactIndex = {{ $customer->contacts->count() > 0 ? $customer->contacts->count() : 0 }};

            // Khởi tạo jqGrid
            $("#contacts-grid").jqGrid({
                datatype: "local",
                colNames: ['', 'Họ và tên', 'Số điện thoại', 'Số tài khoản', 'Ngân hàng', 'Chức vụ',
                    'Tình trạng'
                ],
                colModel: [{
                        name: 'checkbox',
                        index: 'checkbox',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return '<input type="checkbox" class="form-check-input contact-checkbox" data-rowid="' +
                                options.rowId + '">';
                        },
                        sortable: false,
                        search: false
                    },
                    {
                        name: 'fullname',
                        index: 'fullname',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            maxlength: 255,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'phone',
                        index: 'phone',
                        width: 120,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            maxlength: 20,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'account_number',
                        index: 'account_number',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            maxlength: 255,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'bank',
                        index: 'bank',
                        width: 150,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            size: 20,
                            maxlength: 255,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'position',
                        index: 'position',
                        width: 120,
                        editable: true,
                        edittype: 'text',
                        editoptions: {
                            size: 15,
                            maxlength: 255,
                            dataInit: function(elem) {
                                $(elem).addClass('form-control');
                            }
                        },
                    },
                    {
                        name: 'status',
                        index: 'status',
                        width: 80,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            var checked = (cellvalue == 1 || cellvalue == '1' || cellvalue ===
                                true) ? 'checked' : '';
                            return '<input type="checkbox" class="form-check-input contact-status" data-rowid="' +
                                options.rowId + '" ' + checked + '>';
                        },
                        sortable: false
                    }
                ],
                rowNum: 10,
                rowList: [10, 20, 30, 50, 100],
                pager: '#contacts-pager',
                sortname: 'fullname',
                viewrecords: true,
                sortorder: "asc",
                caption: "",
                height: 'auto',
                autowidth: true,
                shrinkToFit: true,
                multiselect: false,
                editurl: 'clientArray',
                cellEdit: true,
                cellsubmit: 'clientArray',
                afterSaveCell: function(rowid, name, val, iRow, iCol) {
                }
            });

            $(document).on('click', function(e) {
                var $target = $(e.target);
                if (!$target.closest('#contacts-grid').length && 
                    !$target.closest('.ui-jqgrid').length &&
                    !$target.closest('#contacts-pager').length) {
                    var $editingInput = $('#contacts-grid').find('input.editable:focus, input[type="text"]:focus');
                    if ($editingInput.length > 0) {
                        $editingInput.blur();
                    }
                }
            });

            setTimeout(function() {
                var btnGroup = $('<div class="btn-group">' +
                    '<button type="button" class="btn btn-sm btn-primary" id="btn-add-contact">' +
                    '<i class="ti ti-plus"></i> @lang('Thêm')</button>' +
                    '<button type="button" class="btn btn-sm btn-secondary" id="btn-copy-contact">' +
                    '<i class="ti ti-copy"></i> @lang('Copy')</button>' +
                    '<button type="button" class="btn btn-sm btn-warning" id="btn-edit-contact">' +
                    '<i class="ti ti-edit"></i> @lang('Sửa')</button>' +
                    '<button type="button" class="btn btn-sm btn-danger" id="btn-delete-contact">' +
                    '<i class="ti ti-trash"></i> @lang('Xóa')</button>' +
                    '<button type="button" class="btn btn-sm btn-info" id="btn-skip-contact">' +
                    '<i class="ti ti-power"></i> @lang('Bỏ qua')</button>' +
                    '<button type="button" class="btn btn-sm btn-success" id="btn-refresh-contact">' +
                    '<i class="ti ti-refresh"></i> @lang('Làm mới')</button>' +
                    '</div>');

                $('#contacts-pager_left').html(btnGroup);
            }, 100);

            // Load dữ liệu từ server
            @if ($customer->contacts->count() > 0)
                var contactsData = [
                    @foreach ($customer->contacts as $index => $contact)
                        {
                            id: 'row_{{ $index }}',
                            fullname: '{{ addslashes($contact->fullname) }}',
                            phone: '{{ addslashes($contact->phone ?? '') }}',
                            account_number: '{{ addslashes($contact->account_number ?? '') }}',
                            bank: '{{ addslashes($contact->bank ?? '') }}',
                            position: '{{ addslashes($contact->position ?? '') }}',
                            status: {{ $contact->status ? 1 : 0 }}
                        }
                        @if (!$loop->last)
                            ,
                        @endif
                    @endforeach
                ];

                for (var i = 0; i < contactsData.length; i++) {
                    $("#contacts-grid").jqGrid('addRowData', contactsData[i].id, {
                        fullname: contactsData[i].fullname,
                        phone: contactsData[i].phone,
                        account_number: contactsData[i].account_number,
                        bank: contactsData[i].bank,
                        position: contactsData[i].position,
                        status: contactsData[i].status
                    });
                }
            @else
                // Thêm dữ liệu mặc định nếu không có contacts
                addContactRow();
            @endif

            $(document).on('click', '#btn-add-contact', function() {
                addContactRow();
            });

            $(document).on('click', '#btn-copy-contact', function() {
                var selectedRowIds = [];
                $('.contact-checkbox:checked').each(function() {
                    selectedRowIds.push($(this).data('rowid'));
                });

                if (selectedRowIds.length > 0) {
                    selectedRowIds.forEach(function(rowId) {
                        var rowData = $("#contacts-grid").jqGrid('getRowData', rowId);
                        var statusCheckbox = $("#contacts-grid").find('tr#' + rowId +
                            ' .contact-status');
                        var status = statusCheckbox.is(':checked') ? 1 : 0;

                        var newRowData = {
                            fullname: rowData.fullname || '',
                            phone: rowData.phone || '',
                            account_number: rowData.account_number || '',
                            bank: rowData.bank || '',
                            position: rowData.position || '',
                            status: status
                        };
                        contactIndex++;
                        var newRowId = 'row_' + contactIndex;
                        $("#contacts-grid").jqGrid('addRowData', newRowId, newRowData);
                    });
                } else {
                    alert('Vui lòng chọn ít nhất một dòng để copy');
                }
            });


            // Xóa liên hệ - sử dụng event delegation
            $(document).on('click', '#btn-delete-contact', function() {
                var selectedRowIds = [];
                $('.contact-checkbox:checked').each(function() {
                    selectedRowIds.push($(this).data('rowid'));
                });

                if (selectedRowIds.length > 0) {
                    if (confirm('Bạn có chắc chắn muốn xóa ' + selectedRowIds.length + ' dòng đã chọn?')) {
                        selectedRowIds.forEach(function(rowId) {
                            $("#contacts-grid").jqGrid('delRowData', rowId);
                        });
                    }
                } else {
                    alert('Vui lòng chọn ít nhất một dòng để xóa');
                }
            });

            // Bỏ qua - clear selection - sử dụng event delegation
            $(document).on('click', '#btn-skip-contact', function() {
                $('.contact-checkbox').prop('checked', false);
                $("#contacts-grid").jqGrid('setSelection', null);
            });

            // Làm mới - reload grid - sử dụng event delegation
            $(document).on('click', '#btn-refresh-contact', function() {
                $("#contacts-grid").jqGrid('setGridParam', {
                    datatype: 'local'
                }).trigger('reloadGrid');
            });

            function addContactRow() {
                contactIndex++;
                var newRowId = 'row_' + contactIndex;
                var newRowData = {
                    fullname: '',
                    phone: '',
                    account_number: '',
                    bank: '',
                    position: '',
                    status: '1'
                };
                $("#contacts-grid").jqGrid('addRowData', newRowId, newRowData);
            }

            // Trước khi submit form, lấy dữ liệu từ grid và tạo hidden inputs
            $('form').on('submit', function(e) {
                var contacts = [];
                var allRowIds = $("#contacts-grid").jqGrid('getDataIDs');

                // Xóa các hidden inputs cũ
                $('input[name^="contacts["]').remove();

                allRowIds.forEach(function(rowId) {
                    var rowData = $("#contacts-grid").jqGrid('getRowData', rowId);
                    var fullname = rowData.fullname || '';
                    var phone = rowData.phone || '';
                    var account_number = rowData.account_number || '';
                    var bank = rowData.bank || '';
                    var position = rowData.position || '';
                    var statusCheckbox = $("#contacts-grid").find('tr#' + rowId +
                        ' .contact-status');
                    var status = statusCheckbox.is(':checked') ? 1 : 0;

                    // Chỉ thêm nếu có fullname
                    if (fullname && fullname.trim() !== '') {
                        contacts.push({
                            fullname: fullname,
                            phone: phone,
                            account_number: account_number,
                            bank: bank,
                            position: position,
                            status: status
                        });
                    }
                });

                // Tạo hidden inputs cho contacts
                contacts.forEach(function(contact, index) {
                    Object.keys(contact).forEach(function(key) {
                        var input = $('<input>').attr({
                            type: 'hidden',
                            name: 'contacts[' + index + '][' + key + ']',
                            value: contact[key]
                        });
                        $('form').append(input);
                    });
                });
            });
        });
    </script>
@endpush
