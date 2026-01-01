<?php

namespace Domains\PurchaseOrder\DataTables;

use Domains\Core\DataTables\DataTables;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Enums\PurchaseOrderStatus;
use Domains\PurchaseOrder\Repositories\PurchaseOrder\PurchaseOrderRepositoryInterface;

class PurchaseOrderDataTable extends DataTables
{
    public function __construct(
        public PurchaseOrderRepositoryInterface $repo
    ) {}

    protected function setColumnHasSearch(): void
    {
        $this->columnHasSearch = ['po_number', 'po_date', 'order_date'];
    }

    protected function setRemoveColumns(): void
    {
        $currentAdmin = get_auth_admin();
        $hasView = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.purchase_order.show');
        $hasDelete = $currentAdmin && $currentAdmin->checkRouteNameAccessOrSuperAdmin('cms.purchase_order.delete');
        $hasAnyAction = $hasView || $hasDelete;
        
        if (!$hasAnyAction) {
            $this->removeColumns[] = 'action';
        }
    }

    public function query()
    {
        $query = $this->repo->getQueryBuilder()->with(['sale', 'customer', 'quoteRequest', 'details']);
        
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
            // Sale chỉ thấy đơn của mình
            if ($currentAdmin->role === AdminRole::SALE) {
                $query->where('sale_id', $currentAdmin->id);
            }
            // LeaderSale chỉ thấy đơn của team mình
            elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                $teamMemberIds = $currentAdmin->getTeamMemberIds();
                $query->whereIn('sale_id', $teamMemberIds);
            }
            // Inter chỉ thấy đơn có báo giá (QuoteRequest) được phân cho mình
            elseif ($currentAdmin->role === AdminRole::INTER) {
                $query->whereHas('quoteRequest', function($q) use ($currentAdmin) {
                    $q->where(function($subQ) use ($currentAdmin) {
                        // Nếu có selected_inter_id thì chỉ Inter đó thấy
                        $subQ->where(function($selectedQ) use ($currentAdmin) {
                            $selectedQ->whereNotNull('selected_inter_id')
                                ->where('selected_inter_id', $currentAdmin->id);
                        })
                        // Hoặc nếu chưa có selected_inter_id thì kiểm tra trong danh sách inters
                        ->orWhere(function($listQ) use ($currentAdmin) {
                            $listQ->whereNull('selected_inter_id')
                                ->whereHas('inters', function($interQ) use ($currentAdmin) {
                                    $interQ->where('admin_id', $currentAdmin->id);
                                });
                        });
                    });
                });
            }
            // LeaderInter chỉ thấy đơn có báo giá được phân cho team mình
            elseif ($currentAdmin->role === AdminRole::LEADER_INTER) {
                $teamMemberIds = $currentAdmin->getTeamMemberIds();
                $query->whereHas('quoteRequest', function($q) use ($teamMemberIds) {
                    $q->where(function($subQ) use ($teamMemberIds) {
                        // Nếu có selected_inter_id thì chỉ Inter trong team thấy
                        $subQ->where(function($selectedQ) use ($teamMemberIds) {
                            $selectedQ->whereNotNull('selected_inter_id')
                                ->whereIn('selected_inter_id', $teamMemberIds);
                        })
                        // Hoặc nếu chưa có selected_inter_id thì kiểm tra trong danh sách inters
                        ->orWhere(function($listQ) use ($teamMemberIds) {
                            $listQ->whereNull('selected_inter_id')
                                ->whereHas('inters', function($interQ) use ($teamMemberIds) {
                                    $interQ->whereIn('admin_id', $teamMemberIds);
                                });
                        });
                    });
                });
            }
        }
        
        // Apply filters from request
        if ($this->request) {
            // Filter by PO number
            if ($this->request->has('filter_po_number') && $this->request->get('filter_po_number')) {
                $poNumber = $this->request->get('filter_po_number');
                $query->where('po_number', 'like', '%' . $poNumber . '%');
            }
            
            // Filter by customer
            if ($this->request->has('filter_customer') && $this->request->get('filter_customer')) {
                $customerId = $this->request->get('filter_customer');
                $query->where('customer_id', $customerId);
            }
            
            // Filter by brand (from details)
            if ($this->request->has('filter_brand') && $this->request->get('filter_brand')) {
                $brandId = $this->request->get('filter_brand');
                $query->whereHas('details', function($q) use ($brandId) {
                    $q->where('brand_id', $brandId);
                });
            }
        }
        
        return $query;
    }

    protected function setEditColumns(): void
    {
        $this->editColumns = [
            'po_number' => 'cms.purchase_orders.datatable.po_number',
            'po_date' => fn($row) => $row->po_date ? $row->po_date->format('d/m/Y') : '-',
            'sale_id' => fn($row) => $row->sale ? ($row->sale->code ?? '') . ($row->sale->code ? ' - ' : '') . $row->sale->fullname : '-',
            'order_date' => fn($row) => $row->order_date ? $row->order_date->format('d/m/Y') : '-',
            'customer_id' => fn($row) => $row->customer ? $row->customer->name : '-',
            'quote_request_id' => fn($row) => $row->quoteRequest ? $row->quoteRequest->code : '-',
            'total_po_price' => function($row) {
                // Tính tổng giá PO từ details
                $total = $row->details->sum('total_po_unit_price');
                return number_format($total, 0, ',', '.');
            },
            'status' => function($row) {
                $status = $row->status instanceof PurchaseOrderStatus ? $row->status : PurchaseOrderStatus::from($row->status ?? 1);
                return view('cms.purchase_orders.datatable.status', ['status' => $status])->render();
            },
        ];
    }

    protected function setAddColumns(): void
    {
        $this->addColumns = [
            'action' => 'cms.purchase_orders.datatable.action',
        ];
    }

    protected function setRawColumns(): void
    {
        $this->rawColumns = ['po_number', 'status', 'action'];
    }

    protected function setConfigColumns(): void
    {
        $this->configColumns = [
            'po_number' => [
                'title' => 'Số PO',
                'orderable' => true,
            ],
            'sale_id' => [
                'title' => 'Nhân viên sale',
                'orderable' => false,
            ],
            'customer_id' => [
                'title' => 'Khách hàng',
                'orderable' => false,
            ],
            'quote_request_id' => [
                'title' => 'Báo giá',
                'orderable' => false,
            ],
            'po_date' => [
                'title' => 'Ngày PO',
                'orderable' => true,
            ],
            'order_date' => [
                'title' => 'Ngày đặt hàng',
                'orderable' => true,
            ],
            'total_po_price' => [
                'title' => 'Tổng giá PO',
                'orderable' => false,
                'addClass' => 'text-right',
            ],
            'status' => [
                'title' => 'Trạng thái chung',
                'orderable' => true,
                'width' => '120px',
                'addClass' => 'text-center',
            ],
            'action' => [
                'title' => 'Action',
                'orderable' => false,
                'exportable' => false,
                'printable' => false,
                'addClass' => 'text-center',
                'width' => '120px'
            ]
        ];
    }
}

