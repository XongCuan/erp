@extends('cms.layouts.master')

@section('title', $pageTitle ?? __('Thêm Admin'))

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-core-form class="block-double-click" :action="route('cms.admin.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('cms.admins.forms.create-left')
                    @include('cms.admins.forms.create-right')
                </div>
                @include('cms.common.forms.actions-fixed')
            </x-core-form>
        </div>
    </div>
@endsection
