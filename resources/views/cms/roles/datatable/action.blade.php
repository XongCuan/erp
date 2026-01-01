@php
    $currentAdmin = get_auth_admin();
    $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.role.edit');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.role.delete');
@endphp

@if($hasEdit)
    <a href="{{ route('cms.role.edit', $id) }}" class="btn btn-icon btn-warning">
        <i class="ti ti-edit"></i>
    </a>
@endif
@if($hasDelete)
    <button class="btn btn-icon btn-danger open-modal-delete" data-load-dt="true" data-table-id="role" data-route="{{ route('cms.role.delete', $id) }}" data-target="#modalAjaxDelete">
        <i class="ti ti-trash"></i>
    </button>
@endif
