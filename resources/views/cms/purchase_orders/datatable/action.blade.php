@php
    $currentAdmin = get_auth_admin();
    $hasView = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.purchase_order.show');
    $hasDelete = $currentAdmin && $currentAdmin->isAdmin() && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.purchase_order.delete');
@endphp

@if($hasView || $hasDelete)
    <div class="btn-group">
        <button class="btn blue btn-xs btn-outline dropdown-toggle" data-toggle="dropdown">
            <i class="fa fa-user"></i> ACTION <i class="fa fa-angle-down"></i>
        </button>
        <ul class="dropdown-menu pull-right" id="divAction_{{ $id }}" style="display: none;">
            @if($hasView)
                <li>
                    <button type="button" class="btnSubmit btn blue btn-outline btn-xs view" onclick="window.location.href='{{ route('cms.purchase_order.show', $id) }}'">
                        Xem
                    </button>
                </li>
            @endif
            @if($hasDelete)
                <li>
                    <button type="button" class="btnSubmit btn blue btn-outline btn-xs open-modal-delete" data-load-dt="true" data-table-id="purchase_order" data-route="{{ route('cms.purchase_order.delete', $id) }}" data-target="#modalAjaxDelete">
                        Xóa
                    </button>
                </li>
            @endif
        </ul>
    </div>
@endif

