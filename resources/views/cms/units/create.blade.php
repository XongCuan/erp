@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Thêm Đơn vị'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.unit.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('cms.units.forms.create-left')
                    @include('cms.units.forms.create-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection


