@php
    $currentAdmin = get_auth_admin();
    $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.brand.edit');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.brand.delete');
    $hasAnyPermission = $hasEdit || $hasDelete;
@endphp

@if($hasAnyPermission)
<div class="btn-group">
    <button class="btn blue btn-xs btn-outline dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-user"></i> ACTION
    </button>
    <ul class="dropdown-menu dropdown-menu-end" id="divAction_{{ $id }}">
        @accessroute('cms.brand.edit')
            <li>
                <a href="{{ route('cms.brand.edit', $id) }}" class="btn btn blue btn-outline btn-xs">
                    <i class="ti ti-edit"></i> Sửa
                </a>
            </li>
        @endaccessroute
        @accessroute('cms.brand.delete')
            <li>
                <button type="button" class="btn btn blue btn-outline btn-xs open-modal-delete" data-load-dt="true" data-table-id="brand" data-route="{{ route('cms.brand.delete', $id) }}" data-target="#modalAjaxDelete">
                    <i class="ti ti-trash"></i> Xóa
                </button>
            </li>
        @endaccessroute
    </ul>
</div>
@endif
