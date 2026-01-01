@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Sửa Hãng'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.brand.update')" type="put" :validate="true">
                <x-core-input type="hidden" name="id" :value="$brand->id" />
                <div class="row justify-content-center">
                    @include('cms.brands.forms.edit-left')
                    @include('cms.brands.forms.edit-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection

