@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Thêm Phương thức thanh toán'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.payment_method.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('cms.payment_methods.forms.create-left')
                    @include('cms.payment_methods.forms.create-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection


