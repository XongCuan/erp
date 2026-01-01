@php
    $currentAdmin = get_auth_admin();
    $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.admin.edit');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.admin.delete');
    $hasAnyPermission = $hasEdit || $hasDelete;
@endphp

@if($hasAnyPermission)
<div class="btn-group">
    <button class="btn blue btn-xs btn-outline dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-user"></i> ACTION
    </button>
    <ul class="dropdown-menu dropdown-menu-end" id="divAction_{{ $id }}">
        @if($hasEdit)
            <li>
                <a href="{{ route('cms.admin.edit', $id) }}" class="btn btn blue btn-outline btn-xs">
                    <i class="ti ti-edit"></i> Sửa
                </a>
            </li>
        @endif
        @if($hasDelete)
            <li>
                <button type="button" class="btn btn blue btn-outline btn-xs open-modal-delete" data-load-dt="true" data-table-id="admin" data-route="{{ route('cms.admin.delete', $id) }}" data-target="#modalAjaxDelete">
                    <i class="ti ti-trash"></i> Xóa
                </button>
            </li>
        @endif
    </ul>
</div>
@endif
