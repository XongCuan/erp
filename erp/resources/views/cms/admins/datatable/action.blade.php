<div class="btn-group">
    <button class="btn blue btn-xs btn-outline dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-user"></i> ACTION
    </button>
    <ul class="dropdown-menu dropdown-menu-end" id="divAction_{{ $id }}">
        @accessroute('cms.admin.edit')
            <li>
                <a href="{{ route('cms.admin.edit', $id) }}" class="btn btn blue btn-outline btn-xs">
                    <i class="ti ti-edit"></i> Sửa
                </a>
            </li>
        @endaccessroute
        @accessroute('cms.admin.delete')
            <li>
                <button type="button" class="btn btn blue btn-outline btn-xs open-modal-delete" data-load-dt="true" data-table-id="admin" data-route="{{ route('cms.admin.delete', $id) }}" data-target="#modalAjaxDelete">
                    <i class="ti ti-trash"></i> Xóa
                </button>
            </li>
        @endaccessroute
    </ul>
</div>
