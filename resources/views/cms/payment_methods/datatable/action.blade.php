@php
    $currentAdmin = get_auth_admin();
    $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.payment_method.edit');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.payment_method.delete');
    $hasAnyPermission = $hasEdit || $hasDelete;
@endphp

@if($hasAnyPermission)
<div class="btn-group">
    <button class="btn blue btn-xs btn-outline dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-user"></i> ACTION
    </button>
    <ul class="dropdown-menu dropdown-menu-end" id="divAction_{{ $id }}">
        @accessroute('cms.payment_method.edit')
            <li>
                <a href="{{ route('cms.payment_method.edit', $id) }}" class="btn btn blue btn-outline btn-xs">
                    <i class="ti ti-edit"></i> Sửa
                </a>
            </li>
        @endaccessroute
        @accessroute('cms.payment_method.delete')
            <li>
                <button type="button" class="btn btn blue btn-outline btn-xs open-modal-delete" data-load-dt="true" data-table-id="payment_method" data-route="{{ route('cms.payment_method.delete', $id) }}" data-target="#modalAjaxDelete">
                    <i class="ti ti-trash"></i> Xóa
                </button>
            </li>
        @endaccessroute
    </ul>
</div>
@endif


