<?php

namespace Domains\QuoteRequest\DataTables;

use Domains\Core\DataTables\DataTables;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Enums\QuoteRequestStatus;
use Domains\QuoteRequest\Repositories\QuoteRequest\QuoteRequestRepositoryInterface;

class QuoteRequestDataTable extends DataTables
{
    public function __construct(
        public QuoteRequestRepositoryInterface $repo
    ) {}

    protected function setColumnHasSearch(): void
    {
        $this->columnHasSearch = ['code', 'request_date'];
    }

    protected function setRemoveColumns(): void
    {
        $currentAdmin = get_auth_admin();
        $hasView = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.quote_request.show');
        $hasDelete = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.quote_request.delete');
        $hasAnyAction = $hasView || $hasDelete;
        
        if (!$hasAnyAction) {
            $this->removeColumns[] = 'action';
        }
        
        // Ẩn cột "Inter lấy giá" cho inter và sale
        if ($currentAdmin) {
            if ($currentAdmin->role === AdminRole::INTER || 
                $currentAdmin->role === AdminRole::SALE) {
                $this->removeColumns[] = 'inters';
            }
        }
    }

    public function query()
    {
        $query = $this->repo->getQueryBuilder()->with(['sale', 'brand', 'customer', 'inters']);
        
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
            // Sale chỉ thấy yêu cầu của mình
            if ($currentAdmin->role === AdminRole::SALE) {
                $query->where('sale_id', $currentAdmin->id);
            }
            // LeaderSale chỉ thấy yêu cầu của team mình
            elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                $teamMemberIds = $currentAdmin->getTeamMemberIds();
                $query->whereIn('sale_id', $teamMemberIds);
            }
            // Inter chỉ thấy yêu cầu được phân cho mình
            elseif ($currentAdmin->role === AdminRole::INTER) {
                $query->whereHas('inters', function($q) use ($currentAdmin) {
                    $q->where('admin_id', $currentAdmin->id);
                });
            }
            // LeaderInter chỉ thấy yêu cầu được phân cho team mình
            elseif ($currentAdmin->role === AdminRole::LEADER_INTER) {
                $teamMemberIds = $currentAdmin->getTeamMemberIds();
                $query->whereHas('inters', function($q) use ($teamMemberIds) {
                    $q->whereIn('admin_id', $teamMemberIds);
                });
            }
        }
        
        // Apply filters from request
        if ($this->request) {
            // Filter by code
            if ($this->request->has('filter_code') && $this->request->get('filter_code')) {
                $code = $this->request->get('filter_code');
                $query->where('code', 'like', '%' . $code . '%');
            }
            
            // Filter by brand
            if ($this->request->has('filter_brand') && $this->request->get('filter_brand')) {
                $brandId = $this->request->get('filter_brand');
                $query->where('brand_id', $brandId);
            }
            
            // Filter by customer
            if ($this->request->has('filter_customer') && $this->request->get('filter_customer')) {
                $customerId = $this->request->get('filter_customer');
                $query->where('customer_id', $customerId);
            }
            
            // Filter by status
            if ($this->request->has('filter_status') && $this->request->get('filter_status') !== '') {
                $status = $this->request->get('filter_status');
                $query->where('status', $status);
            }
        }
        
        return $query;
    }

    protected function setEditColumns(): void
    {
        $this->editColumns = [
            'code' => 'cms.quote_requests.datatable.code',
            'sale_id' => fn($row) => $row->sale ? ($row->sale->code ?? '') . ($row->sale->code ? ' - ' : '') . $row->sale->fullname : '-',
            'brand_id' => fn($row) => $row->brand ? $row->brand->name : '-',
            'customer_id' => fn($row) => $row->customer ? $row->customer->name : '-',
            'customer_type' => fn($row) => $row->customer_type ? $row->customer_type->label() : ($row->customer && $row->customer->type ? $row->customer->type->label() : '-'),
            'request_date' => fn($row) => $row->request_date ? $row->request_date->format('d/m/Y') : '-',
            'inters' => fn($row) => $row->inters->map(function($admin) {
                if (!$admin->code) {
                    return '';
                }
                $roleName = $admin->role ? $admin->role->description() : '';
                return $admin->code . ($roleName ? '_' . $roleName : '');
            })->filter()->join('; '),
            'manager' => function($row) {
                if (!$row->sale || !$row->sale->code) {
                    return '-';
                }
                $roleName = $row->sale->role ? $row->sale->role->description() : '';
                return $row->sale->code . ($roleName ? '_' . $roleName : '');
            },
            'status' => function($row) {
                $status = $row->status instanceof QuoteRequestStatus ? $row->status : QuoteRequestStatus::from($row->status ?? 1);
                return view('cms.quote_requests.datatable.status', ['status' => $status])->render();
            },
        ];
    }

    protected function setAddColumns(): void
    {
        $this->addColumns = [
            'action' => 'cms.quote_requests.datatable.action',
        ];
    }

    protected function setRawColumns(): void
    {
        $this->rawColumns = ['code', 'status', 'action'];
    }

    protected function setConfigColumns(): void
    {
        $this->configColumns = [
            'code' => [
                'title' => 'Mã yêu cầu báo giá',
                'orderable' => true,
            ],
            'sale_id' => [
                'title' => 'Nhân viên Sales',
                'orderable' => false,
            ],
            'brand_id' => [
                'title' => 'Hãng',
                'orderable' => false,
            ],
            'customer_id' => [
                'title' => 'Tên khách hàng',
                'orderable' => false,
            ],
            'customer_type' => [
                'title' => 'Loại KH',
                'orderable' => false,
            ],
            'request_date' => [
                'title' => 'Ngày yêu cầu',
                'orderable' => true,
            ],
            'inters' => [
                'title' => 'Inter lấy giá',
                'orderable' => false,
            ],
            'manager' => [
                'title' => 'Nhân viên quản lý',
                'orderable' => false,
            ],
            'status' => [
                'title' => 'Trạng thái',
                'orderable' => true,
                'width' => '120px',
                'addClass' => 'text-center',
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

