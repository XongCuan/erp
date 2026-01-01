@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Sửa Phương thức thanh toán'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.payment_method.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $paymentMethod->id }}">
                <div class="row justify-content-center">
                    @include('cms.payment_methods.forms.edit-left')
                    @include('cms.payment_methods.forms.edit-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection


