@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Sửa Khách hàng'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.customer.update')" type="put" :validate="true">
                <x-core-input type="hidden" name="id" :value="$customer->id" />
                <div class="row justify-content-center">
                    @include('cms.customers.forms.edit-left')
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
                    history.back();
                }
            });
        });
    </script>
@endpush


