@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Nhập mới ĐƠN ĐẶT HÀNG'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.purchase_order.store')" type="post" :validate="true" enctype="multipart/form-data">
                <div class="row justify-content-center">
                    @include('cms.purchase_orders.forms.create-left')
                </div>
                <!-- Action buttons at bottom -->
                <div class="mt-4 d-flex justify-content-between btn-action-footer">
                    <div>
                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                            @lang('Đóng') (ESC)
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" title="@lang('Lưu')" name="submitter" value="save">@lang('Lưu') (Ctrl+S)</button>
                        <button type="submit" class="btn btn-success" title="@lang('Đặt hàng')" name="submitter" value="placeOrder" id="btn-place-order">@lang('Đặt hàng')</button>
                        <button type="submit" class="btn" name="submitter" value="saveAndExit">
                            @lang('Lưu & thoát')
                        </button>
                    </div>
                </div>
            </x-core-form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $(document).on('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    var $form = $('form.block-double-click');
                    if ($form.length > 0) {
                        $form.find('button[name="submitter"][value="save"]').click();
                    }
                }
                if (e.key === 'Escape') {
                    window.location.href = '{{ route('cms.purchase_order.index') }}';
                }
            });
        });
    </script>
@endpush

