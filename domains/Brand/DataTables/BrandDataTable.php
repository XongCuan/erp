<?php

namespace Domains\Brand\DataTables;

use Domains\Brand\Repositories\Brand\BrandRepositoryInterface;
use Domains\Core\DataTables\DataTables;
use Domains\Core\Enums\AdminRole;

class BrandDataTable extends DataTables
{
    public function __construct(
        public BrandRepositoryInterface $repo
    ) {}

    protected function setColumnHasSearch(): void
    {
        $this->columnHasSearch = ['name'];
    }

    protected function setRemoveColumns(): void
    {
        $currentAdmin = get_auth_admin();
        $hasEdit = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.brand.edit');
        $hasDelete = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.brand.delete');
        $hasAnyAction = $hasEdit || $hasDelete;
        
        if (!$hasAnyAction) {
            $this->removeColumns[] = 'action';
        }
        if (!$currentAdmin || (!$currentAdmin->checkIsSuperAdmin() && $currentAdmin->role !== AdminRole::ADMIN)) {
            $this->removeColumns[] = 'admins';
        }
    }

    public function query()
    {
        $query = $this->repo->getQueryBuilder()->with('admins');
        
        // Nếu là INTER hoặc LEADER_INTER, chỉ hiển thị brands mà họ được phân
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
            if ($currentAdmin->role && in_array($currentAdmin->role, [AdminRole::INTER, AdminRole::LEADER_INTER])) {
                $query->whereHas('admins', function($q) use ($currentAdmin) {
                    $q->where('admin_id', $currentAdmin->id);
                });
            }
        }
        
        // Apply filters from request
        if ($this->request) {
            // Filter by name
            if ($this->request->has('filter_name') && $this->request->get('filter_name')) {
                $name = $this->request->get('filter_name');
                $query->where('name', 'like', '%' . $name . '%');
            }
        }
        
        return $query;
    }

    protected function setEditColumns(): void
    {
        $this->editColumns = [
            'name' => 'cms.brands.datatable.name',
            'admins' => fn($row) => $row->admins->map(function($admin) {
                return $admin->fullname . ($admin->role ? ' (' . $admin->role->description() . ')' : '');
            })->join(', ')
        ];
    }

    protected function setAddColumns(): void
    {
        $this->addColumns = [
            'action' => 'cms.brands.datatable.action',
        ];
    }

    protected function setRawColumns(): void
    {
        $this->rawColumns = ['name', 'action', 'admins'];
    }

    protected function setConfigColumns(): void
    {
        $this->configColumns = [
            'name' => [
                'title' => 'Tên hãng',
                'orderable' => true,
            ],
            'admins' => [
                'title' => 'Phân Inter',
                'orderable' => false,
                'addClass' => 'text-start',
            ],
            'action' => [
                'title' => 'Hành động',
                'orderable' => false,
                'exportable' => false,
                'printable' => false,
                'addClass' => 'text-center',
                'width' => '120px'
            ]
        ];
    }
}

