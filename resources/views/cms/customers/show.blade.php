@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Xem Khách hàng'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Mã khách hàng'): {{ $customer->code ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Loại khách hàng'): {{ $customer->type ? $customer->type->description() : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <span>@lang('Tên khách hàng'): {{ $customer->name ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <span>@lang('Tên viết tắt'): {{ $customer->short_name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <span>@lang('Địa chỉ'): {{ $customer->address ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Người liên hệ'): {{ $customer->contact_person ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Chức vụ'): {{ $customer->position ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <span>@lang('Mã số thuế'): {{ $customer->tax_code ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Số điện thoại'): {{ $customer->phone ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="mb-3">
                                <span>@lang('Email'): {{ $customer->email ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <span>@lang('Phương thức thanh toán'): {{ $customer->payment_method ?? '-' }}</span>
                            </div>
                        </div>

                        @if($customer->sale)
                        <div class="col-md-6 col-12">
                            <div class="mb-3 mt-3">
                                <span>@lang('Thuộc Sale'): {{ ($customer->sale->code ?? '') . ($customer->sale->code ? ' - ' : '') . $customer->sale->fullname }} ({{ $customer->sale->role->description() }})</span>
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

                    <div class="mt-4 d-flex justify-content-between btn-action-footer">
                        <div>
                            <button type="button" class="btn btn-secondary" onclick="window.close() || history.back()">
                                @lang('Đóng') (ESC)
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            @accessroute('cms.customer.edit')
                                <a href="{{ route('cms.customer.edit', $customer->id) }}" class="btn btn-primary">
                                    @lang('Chỉnh sửa')
                                </a>
                            @endaccessroute
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('libs-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/ui-lightness/jquery-ui.min.css">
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
            $("#contacts-grid").jqGrid({
                datatype: "local",
                colNames: ['', 'Họ và tên', 'Số điện thoại', 'Số tài khoản', 'Ngân hàng', 'Chức vụ', 'Tình trạng'],
                colModel: [
                    {
                        name: 'checkbox',
                        index: 'checkbox',
                        width: 50,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            return '<input type="checkbox" class="form-check-input contact-checkbox" data-rowid="' + options.rowId + '" disabled>';
                        },
                        sortable: false,
                        search: false
                    },
                    {
                        name: 'fullname',
                        index: 'fullname',
                        width: 150,
                        editable: false
                    },
                    {
                        name: 'phone',
                        index: 'phone',
                        width: 120,
                        editable: false
                    },
                    {
                        name: 'account_number',
                        index: 'account_number',
                        width: 150,
                        editable: false
                    },
                    {
                        name: 'bank',
                        index: 'bank',
                        width: 150,
                        editable: false
                    },
                    {
                        name: 'position',
                        index: 'position',
                        width: 120,
                        editable: false
                    },
                    {
                        name: 'status',
                        index: 'status',
                        width: 80,
                        align: 'center',
                        formatter: function(cellvalue, options, rowObject) {
                            var isChecked = (cellvalue == 1 || cellvalue == '1' || cellvalue === true);
                            if (isChecked) {
                                return '<i class="ti ti-check" style="color: #000; font-size: 18px;"></i>';
                            }
                            return '';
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
                cellEdit: false
            });

            @if($customer->contacts->count() > 0)
                var contactsData = [
                    @foreach($customer->contacts as $index => $contact)
                    {
                        id: 'row_{{ $index }}',
                        fullname: '{{ addslashes($contact->fullname) }}',
                        phone: '{{ addslashes($contact->phone ?? '') }}',
                        account_number: '{{ addslashes($contact->account_number ?? '') }}',
                        bank: '{{ addslashes($contact->bank ?? '') }}',
                        position: '{{ addslashes($contact->position ?? '') }}',
                        status: {{ $contact->status ? 1 : 0 }}
                    }@if(!$loop->last),@endif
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
            @endif

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    window.close() || history.back();
                }
            });
        });
    </script>
@endpush

