@extends('cms.layouts.datatable')

@section('title', $pageTitle ?? __('Danh sách Admin'))

@section('datatable')
@include('cms.common.datatables.toggle-column-datatable')
    <div class="table-responsive position-relative">
        {!! $dataTable->table(['class' => 'table table-bordered'], true) !!}
    </div>
@endsection
