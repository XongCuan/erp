@extends('cms.layouts.datatable')

@section('datatable')
    <div class="table-responsive position-relative">
        @include('cms.common.datatables.toggle-column-datatable')
        {{ $dataTable->table(['class' => 'table table-bordered'], true) }}
    </div>
@endsection
