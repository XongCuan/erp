@php
    $currentAdmin = get_auth_admin();
    $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.permission.edit');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.permission.delete');
@endphp

@if($hasEdit)
    <button type="button" data-route="{{ route('cms.permission.edit', $id) }}" class="btn btn-icon btn-warning open-modal-form">
        <i class="ti ti-edit"></i>
    </button>
@endif
@if($hasDelete)
    <button class="btn btn-icon btn-danger open-modal-delete" data-load-dt="true" data-table-id="permission" data-route="{{ route('cms.permission.delete', $id) }}" data-target="#modalAjaxDelete">
        <i class="ti ti-trash"></i>
    </button>
@endif
