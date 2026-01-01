<?php

namespace Domains\Debt\Http\Controllers\Cms\Debt;

use Domains\Admin\Models\Admin;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Enums\DebtStatus;
use Domains\Core\Facades\Utilities;
use Domains\Core\Services\File\FileUploadService;
use Domains\Customer\Models\Customer;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Debt\DataTables\DebtDataTable;
use Domains\Debt\Http\Requests\Debt\DebtRequest;
use Domains\Debt\Http\Requests\Debt\DebtPaymentRequest;
use Domains\Debt\Models\Debt;
use Domains\Debt\Models\DebtDetail;
use Domains\Debt\Models\DebtPayment;
use Domains\Debt\Repositories\Debt\DebtRepositoryInterface;
use Domains\Debt\Exports\DebtExport;
use Domains\PurchaseOrder\Models\PurchaseOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class DebtController extends Controller
{
    public function __construct(
        public DebtRepositoryInterface $repository
    ) {}

    /**
     * Get title prefix based on current admin role
     */
    private function getTitlePrefix(): string
    {
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && $currentAdmin->role) {
            return match ($currentAdmin->role) {
                AdminRole::SALE => 'Công nợ_Sale',
                AdminRole::LEADER_SALE => 'Công nợ_Sale',
                AdminRole::ADMIN => 'Công nợ',
                AdminRole::ACCOUNTANT => 'Công nợ',
                default => 'Công nợ_Sale',
            };
        }
        return 'Công nợ_Sale';
    }

    public function index(DebtDataTable $datatable): View|JsonResponse
    {
        $customers = Customer::all();
        
        return $datatable->render('cms.debts.index', [
            'pageTitle' => $this->getTitlePrefix(),
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Công nợ')),
            'customers' => $customers,
        ]);
    }

    public function create(Request $request): View
    {
        $currentAdmin = get_auth_admin();
        
        // Lấy danh sách sale admins - LeaderSale chỉ thấy team mình
        $saleAdminsQuery = Admin::whereIn('role', [
            AdminRole::SALE->value,
            AdminRole::LEADER_SALE->value
        ]);
        if ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            $saleAdminsQuery->whereIn('id', $teamMemberIds);
        }
        $saleAdmins = $saleAdminsQuery->get();

        // Lấy danh sách sale leaders
        $saleLeaders = Admin::where('role', AdminRole::LEADER_SALE->value)->get();

        $customers = Customer::all();
        
        // Lấy danh sách PO đã hoàn thành hoặc đã xuất hóa đơn để chọn
        $purchaseOrders = PurchaseOrder::whereIn('status', [
            \Domains\Core\Enums\PurchaseOrderStatus::COMPLETED->value,
            \Domains\Core\Enums\PurchaseOrderStatus::INVOICE_ISSUED->value,
            \Domains\Core\Enums\PurchaseOrderStatus::SALES_REQUEST_INVOICE->value,
        ])
            ->with(['customer', 'sale'])
            ->get();

        // Nếu có po_id từ query string, lấy PO đó và tự động điền data
        $selectedPoId = $request->get('po_id');
        $selectedPurchaseOrder = null;
        $defaultData = [];
        
        if ($selectedPoId) {
            $selectedPurchaseOrder = PurchaseOrder::with(['customer', 'sale.team.leader', 'details.brand', 'details.quoteRequestDetail'])
                ->find($selectedPoId);
            
            if ($selectedPurchaseOrder) {
                // Tự động điền các trường từ PO
                $defaultData = [
                    'customer_id' => $selectedPurchaseOrder->customer_id,
                    'sale_id' => $selectedPurchaseOrder->sale_id,
                    'related_pos' => $selectedPurchaseOrder->po_number,
                    'invoice_date' => $selectedPurchaseOrder->po_date ? $selectedPurchaseOrder->po_date->format('Y-m-d') : date('Y-m-d'),
                    'debt_aging_date' => date('Y-m-d'),
                    'payment_method' => $selectedPurchaseOrder->payment_method ?? 'Trả sau',
                    'advance_payment' => $selectedPurchaseOrder->advance_payment_amount ?? 0,
                ];
                
                // Tìm sale leader từ sale's team
                if ($selectedPurchaseOrder->sale && $selectedPurchaseOrder->sale->team && $selectedPurchaseOrder->sale->team->leader_id) {
                    $defaultData['sale_leader_id'] = $selectedPurchaseOrder->sale->team->leader_id;
                }
                
                // Lấy loại khách hàng từ customer
                if ($selectedPurchaseOrder->customer && $selectedPurchaseOrder->customer->type) {
                    $defaultData['customer_type'] = $selectedPurchaseOrder->customer->type->value;
                }
            }
        }

        return view('cms.debts.create')
            ->with('pageTitle', 'Nhập mới ' . $this->getTitlePrefix())
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Công nợ'), route('cms.debt.index'))->add(trans('Thêm')))
            ->with('currentAdmin', $currentAdmin)
            ->with('saleAdmins', $saleAdmins)
            ->with('saleLeaders', $saleLeaders)
            ->with('customers', $customers)
            ->with('purchaseOrders', $purchaseOrders)
            ->with('selectedPurchaseOrder', $selectedPurchaseOrder)
            ->with('selectedPoId', $selectedPoId)
            ->with('defaultData', $defaultData);
    }

    public function store(DebtRequest $request)
    {
        try {
            $data = $request->validated();

            if (empty($data['debt']['invoice_number'])) {
                $data['debt']['invoice_number'] = Utilities::generateCode(
                    Debt::class,
                    'HD',
                    'invoice_number',
                    8
                );
            }

            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['debt']['sale_id'] = $currentAdmin->id;
            }

            // Set default dates
            if (empty($data['debt']['invoice_date'])) {
                $data['debt']['invoice_date'] = now()->format('Y-m-d');
            }
            if (empty($data['debt']['debt_aging_date'])) {
                $data['debt']['debt_aging_date'] = now()->format('Y-m-d');
            }

            // Set default status
            if (empty($data['debt']['status'])) {
                $data['debt']['status'] = DebtStatus::UNPAID->value;
            }

            // Calculate total_payment_amount from details if not provided
            if (empty($data['debt']['total_payment_amount']) && isset($data['details']) && is_array($data['details'])) {
                $totalAmount = 0;
                foreach ($data['details'] as $detail) {
                    if (isset($detail['total_amount'])) {
                        $totalAmount += $detail['total_amount'];
                    }
                }
                $data['debt']['total_payment_amount'] = $totalAmount;
            }

            // Calculate total_po_price from details if not provided
            if (empty($data['debt']['total_po_price']) && isset($data['details']) && is_array($data['details'])) {
                $totalPoPrice = 0;
                foreach ($data['details'] as $detail) {
                    if (isset($detail['total_po_price'])) {
                        $totalPoPrice += $detail['total_po_price'];
                    }
                }
                $data['debt']['total_po_price'] = $totalPoPrice;
            }

            // Handle related_pos - get from po-select if not in debt array
            if (empty($data['debt']['related_pos']) && $request->has('debt.related_pos')) {
                $relatedPos = $request->input('debt.related_pos');
                if (is_array($relatedPos)) {
                    $data['debt']['related_pos'] = implode(';', $relatedPos);
                } else {
                    $data['debt']['related_pos'] = $relatedPos;
                }
            }

            // Calculate remaining amount
            $data['debt']['remaining_amount'] = $data['debt']['total_payment_amount'] - ($data['debt']['advance_payment'] ?? 0);

            $debt = $this->repository->create($data['debt']);

            // Create details - handle both array and JSON string
            if ($debt) {
                $detailsData = [];
                if (isset($data['details']) && is_array($data['details'])) {
                    $detailsData = $data['details'];
                } elseif ($request->has('details_json')) {
                    $detailsJson = $request->input('details_json');
                    $detailsData = json_decode($detailsJson, true) ?? [];
                }
                
                foreach ($detailsData as $detailData) {
                    if (!empty($detailData['product_description'])) {
                        $debt->details()->create($detailData);
                    }
                }
            }

            // Handle file upload
            if ($debt && $request->hasFile('attached_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('debts/' . $debt->id . '/');

                foreach ($request->file('attached_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $debt->attached_file ?? [];
                    $debt->attached_file = array_merge($existingFiles, $uploadedFiles);
                    $debt->save();
                }
            }

            if ($debt) {
                return $request->input('submitter') == 'save'
                    ? redirect()->route('cms.debt.show', $debt->id)->with('success', __('notifySuccess'))
                    : redirect()->route('cms.debt.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function show($id): View
    {
        $debt = $this->repository->findOrFail($id);
        $currentAdmin = get_auth_admin();

        // Sale chỉ thấy công nợ của mình
        if ($currentAdmin && $currentAdmin->role === AdminRole::SALE) {
            if ($debt->sale_id !== $currentAdmin->id) {
                abort(403);
            }
        }
        // LeaderSale chỉ thấy công nợ của team mình
        elseif ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            if (!in_array($debt->sale_id, $teamMemberIds)) {
                abort(403);
            }
        }

        $debt->load(['sale', 'saleLeader', 'customer', 'details.brand', 'payments']);

        // Lấy danh sách sale admins - LeaderSale chỉ thấy team mình
        $saleAdminsQuery = Admin::whereIn('role', [
            AdminRole::SALE->value,
            AdminRole::LEADER_SALE->value
        ]);
        if ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            $saleAdminsQuery->whereIn('id', $teamMemberIds);
        }
        $saleAdmins = $saleAdminsQuery->get();

        // Lấy danh sách sale leaders
        $saleLeaders = Admin::where('role', AdminRole::LEADER_SALE->value)->get();

        $customers = Customer::all();

        return view('cms.debts.show')
            ->with('pageTitle', $this->getTitlePrefix() . ' - ' . ($debt->invoice_number ?? ''))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Công nợ'), route('cms.debt.index'))->add(trans('Xem')))
            ->with('debt', $debt)
            ->with('currentAdmin', $currentAdmin)
            ->with('saleAdmins', $saleAdmins)
            ->with('saleLeaders', $saleLeaders)
            ->with('customers', $customers);
    }

    public function update(DebtRequest $request, $id)
    {
        try {
            $debt = $this->repository->findOrFail($id);
            $data = $request->validated();

            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['debt']['sale_id'] = $currentAdmin->id;
            }

            // Calculate total_payment_amount from details if not provided
            if (empty($data['debt']['total_payment_amount']) && isset($data['details']) && is_array($data['details'])) {
                $totalAmount = 0;
                foreach ($data['details'] as $detail) {
                    if (isset($detail['total_amount'])) {
                        $totalAmount += $detail['total_amount'];
                    }
                }
                $data['debt']['total_payment_amount'] = $totalAmount;
            }

            // Calculate remaining amount
            $totalPaid = $debt->payments()->sum('payment_amount');
            $data['debt']['remaining_amount'] = $data['debt']['total_payment_amount'] - $totalPaid - ($data['debt']['advance_payment'] ?? 0);

            $debt->update($data['debt']);

            // Update details - handle both array and JSON string
            $detailsData = [];
            if (isset($data['details']) && is_array($data['details'])) {
                $detailsData = $data['details'];
            } elseif ($request->has('details_json')) {
                $detailsJson = $request->input('details_json');
                $detailsData = json_decode($detailsJson, true) ?? [];
            }
            
            if (!empty($detailsData)) {
                // Delete existing details
                $debt->details()->delete();
                
                // Create new details
                foreach ($detailsData as $detailData) {
                    if (!empty($detailData['product_description'])) {
                        $debt->details()->create($detailData);
                    }
                }
            }

            // Handle file upload
            if ($request->hasFile('attached_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('debts/' . $debt->id . '/');

                foreach ($request->file('attached_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $debt->attached_file ?? [];
                    $debt->attached_file = array_merge($existingFiles, $uploadedFiles);
                    $debt->save();
                }
            }

            // Update status
            $debt->updateStatus();

            return to_route('cms.debt.show', $debt->id)->with('success', __('notifySuccess'));
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function delete($id)
    {
        try {
            $this->repository->delete($id);
            return utilities()->responseAjax();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }

    /**
     * Add payment to debt
     */
    public function addPayment(DebtPaymentRequest $request, $id): JsonResponse
    {
        try {
            $debt = $this->repository->findOrFail($id);
            $data = $request->validated();

            // Get next payment instance
            $lastPayment = $debt->payments()->orderBy('payment_instance', 'desc')->first();
            $nextInstance = $lastPayment ? $lastPayment->payment_instance + 1 : 1;

            $payment = new DebtPayment();
            $payment->debt_id = $debt->id;
            $payment->payment_date = $data['payment_date'];
            $payment->payment_amount = $data['payment_amount'];
            $payment->payment_instance = $nextInstance;
            $payment->description = $data['description'] ?? null;
            
            // Calculate overdue days
            $dueDate = $debt->debt_aging_date 
                ? $debt->debt_aging_date->addDays($debt->payment_days)
                : null;
            
            if ($dueDate && $payment->payment_date->greaterThan($dueDate)) {
                $payment->overdue_days = $payment->payment_date->diffInDays($dueDate);
                // Calculate late payment fee (có thể tính theo công thức riêng)
                $payment->late_payment_fee = $payment->payment_amount * 0.01 * $payment->overdue_days; // Ví dụ: 1% mỗi ngày
            }

            // Handle file upload
            if ($request->hasFile('attached_file')) {
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('debts/' . $debt->id . '/payments/');
                $fileUploadService->setFile($request->file('attached_file'));
                $fileUploadService->upload();
                $payment->attached_file = [$fileUploadService->getInstance()];
            }

            $payment->save();

            // Update debt status and remaining amount
            $debt->updateStatus();
            
            // Ensure status is PARTIALLY_PAID if not completed
            if ($debt->status !== DebtStatus::COMPLETED) {
                $debt->status = DebtStatus::PARTIALLY_PAID;
                $debt->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm thanh toán thành công',
                'payment' => $payment->load('debt')
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Complete debt
     */
    public function complete($id): JsonResponse
    {
        try {
            $debt = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::ADMIN, AdminRole::ACCOUNTANT])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            if ($debt->status === DebtStatus::COMPLETED) {
                return response()->json(['success' => false, 'message' => 'Công nợ đã hoàn thành'], 400);
            }

            $debt->status = DebtStatus::COMPLETED;
            $debt->due_date_warning = 'Hoàn thành';
            $debt->save();

            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển trạng thái sang Hoàn thành'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Get purchase order details for creating debt
     */
    public function getPurchaseOrderDetails(Request $request): JsonResponse
    {
        try {
            $poNumbers = $request->get('po_ids', []);
            
            if (empty($poNumbers) || !is_array($poNumbers)) {
                return response()->json(['details' => []]);
            }
            
            $purchaseOrders = PurchaseOrder::whereIn('po_number', $poNumbers)
                ->with(['details.brand', 'customer', 'sale'])
                ->get();
            
            $details = collect();
            $relatedPos = [];
            
            foreach ($purchaseOrders as $po) {
                $relatedPos[] = $po->po_number;
                
                foreach ($po->details as $detail) {
                    $vatPercent = $po->details->count() > 0 ? 0.1 : 0.1; // Default 10%, can be customized
                    $vatAmount = $detail->total_po_unit_price * $vatPercent;
                    $totalAmount = $detail->total_po_unit_price + $vatAmount;
                    
                    $details->push([
                        'po_detail_code' => $detail->detail_code,
                        'order_date' => $po->order_date ? $po->order_date->format('Y-m-d') : null,
                        'product_description' => $detail->product_description,
                        'invoice_name' => $detail->invoice_name_sales,
                        'brand_id' => $detail->brand_id ?: '',
                        'brand_name' => $detail->brand ? $detail->brand->name : '',
                        'quantity' => $detail->customer_order_quantity,
                        'unit' => $detail->unit,
                        'unit_price' => $detail->po_unit_price,
                        'total_po_price' => $detail->total_po_unit_price,
                        'vat_amount' => $vatAmount,
                        'total_amount' => $totalAmount,
                        'purchase_order_detail_id' => $detail->id,
                    ]);
                }
            }
            
            return response()->json([
                'details' => $details,
                'related_pos' => implode(';', $relatedPos)
            ]);
        } catch (\Throwable $th) {
            return response()->json(['details' => []], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $query = $this->repository->getQueryBuilder()->with(['sale', 'saleLeader', 'customer', 'details', 'payments']);
            
            // Apply same filters as DataTable
            $currentAdmin = get_auth_admin();
            if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
                if ($currentAdmin->role === AdminRole::SALE) {
                    $query->where('sale_id', $currentAdmin->id);
                } elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereIn('sale_id', $teamMemberIds);
                }
            }
            
            // Apply filters from request
            if ($request->has('filter_invoice_number') && $request->get('filter_invoice_number')) {
                $query->where('invoice_number', 'like', '%' . $request->get('filter_invoice_number') . '%');
            }
            if ($request->has('filter_customer') && $request->get('filter_customer')) {
                $query->where('customer_id', $request->get('filter_customer'));
            }
            if ($request->has('filter_status') && $request->get('filter_status')) {
                $query->where('status', $request->get('filter_status'));
            }
            
            $filename = 'cong-no-' . date('YmdHis') . '.xlsx';
            
            return Excel::download(new DebtExport($query), $filename);
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }
}

