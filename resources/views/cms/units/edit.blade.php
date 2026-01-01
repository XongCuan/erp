@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Sửa Đơn vị'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.unit.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $unit->id }}">
                <div class="row justify-content-center">
                    @include('cms.units.forms.edit-left')
                    @include('cms.units.forms.edit-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection


