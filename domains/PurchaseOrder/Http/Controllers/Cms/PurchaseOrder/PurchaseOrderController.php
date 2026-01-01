<?php

namespace Domains\PurchaseOrder\Http\Controllers\Cms\PurchaseOrder;

use Domains\Admin\Models\Admin;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Enums\PurchaseOrderStatus;
use Domains\Core\Facades\Utilities;
use Domains\Core\Services\File\FileUploadService;
use Domains\Customer\Models\Customer;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Enums\QuoteRequestStatus;
use Domains\PurchaseOrder\DataTables\PurchaseOrderDataTable;
use Domains\PurchaseOrder\Http\Requests\PurchaseOrder\PurchaseOrderRequest;
use Domains\PurchaseOrder\Models\CommissionSlip;
use Domains\PurchaseOrder\Models\PurchaseOrder;
use Domains\PurchaseOrder\Models\PurchaseOrderDetail;
use Domains\PurchaseOrder\Repositories\PurchaseOrder\PurchaseOrderRepositoryInterface;
use Domains\PurchaseOrder\Exports\PurchaseOrderExport;
use Domains\PaymentMethod\Models\PaymentMethod;
use Domains\QuoteRequest\Models\QuoteRequest;
use Domains\QuoteRequest\Models\QuoteRequestDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseOrderController extends Controller
{
    public function __construct(
        public PurchaseOrderRepositoryInterface $repository
    ) {}

    /**
     * Get title prefix based on current admin role
     */
    private function getTitlePrefix(): string
    {
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && $currentAdmin->role) {
            return match ($currentAdmin->role) {
                AdminRole::SALE => 'ĐƠN ĐẶT HÀNG_SALE',
                AdminRole::LEADER_SALE => 'ĐƠN ĐẶT HÀNG_SALE_MANAGER',
                AdminRole::ADMIN => 'ĐƠN ĐẶT HÀNG_MANAGER',
                default => 'ĐƠN ĐẶT HÀNG_SALE',
            };
        }
        return 'ĐƠN ĐẶT HÀNG_SALE';
    }

    public function index(PurchaseOrderDataTable $datatable): View|JsonResponse
    {
        $brands = \Domains\Brand\Models\Brand::all();
        $customers = Customer::all();
        
        return $datatable->render('cms.purchase_orders.index', [
            'pageTitle' => $this->getTitlePrefix(),
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Đơn đặt hàng')),
            'brands' => $brands,
            'customers' => $customers,
        ]);
    }

    public function create(): View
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

        $customers = Customer::all();
        $quoteRequests = QuoteRequest::whereIn('status', [
            QuoteRequestStatus::QUOTED_TO_CUSTOMER->value,
            QuoteRequestStatus::PO_RECEIVED->value
        ])
            ->with(['customer', 'sale'])
            ->get();

        return view('cms.purchase_orders.create')
            ->with('pageTitle', 'Nhập mới ' . $this->getTitlePrefix())
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Đơn đặt hàng'), route('cms.purchase_order.index'))->add(trans('Thêm')))
            ->with('currentAdmin', $currentAdmin)
            ->with('saleAdmins', $saleAdmins)
            ->with('customers', $customers)
            ->with('quoteRequests', $quoteRequests)
            ->with('paymentMethods', PaymentMethod::all());
    }

    public function store(PurchaseOrderRequest $request)
    {
        try {
            $data = $request->validated();

            if (empty($data['purchase_order']['po_number'])) {
                $data['purchase_order']['po_number'] = Utilities::generateCode(
                    PurchaseOrder::class,
                    'PO',
                    'po_number',
                    5
                );
            }

            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['purchase_order']['sale_id'] = $currentAdmin->id;
            }

            // Set default order_date to today
            if (empty($data['purchase_order']['order_date'])) {
                $data['purchase_order']['order_date'] = now()->format('Y-m-d');
            }

            // Set default status to a valid enum value to avoid DB NOT NULL violation
            // Nếu chưa chọn trạng thái, mặc định là RESERVE_FOR_PO
            if (empty($data['purchase_order']['status'])) {
                $data['purchase_order']['status'] = PurchaseOrderStatus::RESERVE_FOR_PO->value;
            }

            // Handle multiple quote_request_ids - take the first one
            if (isset($data['purchase_order']['quote_request_ids']) && is_array($data['purchase_order']['quote_request_ids'])) {
                $quoteRequestIds = array_filter($data['purchase_order']['quote_request_ids']);
                if (!empty($quoteRequestIds)) {
                    $data['purchase_order']['quote_request_id'] = reset($quoteRequestIds);
                }
                unset($data['purchase_order']['quote_request_ids']);
            }

            $purchaseOrder = $this->repository->create($data['purchase_order']);

            // Create details
            if ($purchaseOrder && isset($data['details']) && is_array($data['details'])) {
                foreach ($data['details'] as $detailData) {
                    if (!empty($detailData['product_description']) || !empty($detailData['quote_request_detail_id'])) {
                        if (empty($detailData['detail_code'])) {
                            $detailCode = $purchaseOrder->po_number . '_' . ($purchaseOrder->details()->count() + 1);
                            $detailData['detail_code'] = $detailCode;
                        }
                        $purchaseOrder->details()->create($detailData);
                    }
                }
            }

            // Create commission slips
            if ($purchaseOrder && isset($data['commission_slips']) && is_array($data['commission_slips'])) {
                foreach ($data['commission_slips'] as $slipData) {
                    if (!empty($slipData['recipient_name']) || !empty($slipData['bank'])) {
                        $purchaseOrder->commissionSlips()->create($slipData);
                    }
                }
            }

            // Handle file uploads
            if ($purchaseOrder && $request->hasFile('customer_po_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('purchase_orders/' . $purchaseOrder->id . '/customer_po/');

                foreach ($request->file('customer_po_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $purchaseOrder->customer_po_file ?? [];
                    $purchaseOrder->customer_po_file = array_merge($existingFiles, $uploadedFiles);
                    $purchaseOrder->save();
                }
            }

            if ($purchaseOrder && $request->hasFile('nameplate_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('purchase_orders/' . $purchaseOrder->id . '/nameplate/');

                foreach ($request->file('nameplate_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $purchaseOrder->nameplate_file ?? [];
                    $purchaseOrder->nameplate_file = array_merge($existingFiles, $uploadedFiles);
                    $purchaseOrder->save();
                }
            }

            if ($purchaseOrder) {
                // Nếu bấm "Đặt hàng", đã set status trong data rồi, chỉ cần redirect
                if ($request->input('submitter') == 'placeOrder') {
                    return redirect()->route('cms.purchase_order.show', $purchaseOrder->id)->with('success', 'Đã đặt hàng thành công');
                }
                
                return $request->input('submitter') == 'save'
                    ? redirect()->route('cms.purchase_order.show', $purchaseOrder->id)->with('success', __('notifySuccess'))
                    : redirect()->route('cms.purchase_order.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function show($id): View
    {
        $purchaseOrder = $this->repository->findOrFail($id);
        $currentAdmin = get_auth_admin();

        // Sale chỉ thấy đơn của mình
        if ($currentAdmin && $currentAdmin->role === AdminRole::SALE) {
            if ($purchaseOrder->sale_id !== $currentAdmin->id) {
                abort(403);
            }
        }
        // LeaderSale chỉ thấy đơn của team mình
        elseif ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            if (!in_array($purchaseOrder->sale_id, $teamMemberIds)) {
                abort(403);
            }
        }

        $purchaseOrder->load(['sale', 'customer', 'quoteRequest', 'details.brand', 'details.inter', 'details.quoteRequest', 'details.quoteRequestDetail', 'commissionSlips']);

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

        $customers = Customer::all();
        $quoteRequests = QuoteRequest::whereIn('status', [
            QuoteRequestStatus::QUOTED_TO_CUSTOMER->value,
            QuoteRequestStatus::PO_RECEIVED->value
        ])
            ->with(['customer', 'sale'])
            ->get();

        return view('cms.purchase_orders.show')
            ->with('pageTitle', $this->getTitlePrefix() . ' - ' . ($purchaseOrder->po_number ?? ''))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Đơn đặt hàng'), route('cms.purchase_order.index'))->add(trans('Xem')))
            ->with('purchaseOrder', $purchaseOrder)
            ->with('currentAdmin', $currentAdmin)
            ->with('saleAdmins', $saleAdmins)
            ->with('customers', $customers)
            ->with('quoteRequests', $quoteRequests);
    }

    public function update(PurchaseOrderRequest $request, $id)
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $data = $request->validated();

            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['purchase_order']['sale_id'] = $currentAdmin->id;
            }

            $purchaseOrder->update($data['purchase_order']);

            // Update details
            if (isset($data['details']) && is_array($data['details'])) {
                // Delete existing details
                $purchaseOrder->details()->delete();
                
                // Create new details
                foreach ($data['details'] as $detailData) {
                    if (!empty($detailData['product_description']) || !empty($detailData['quote_request_detail_id'])) {
                        if (empty($detailData['detail_code'])) {
                            $detailCode = $purchaseOrder->po_number . '_' . ($purchaseOrder->details()->count() + 1);
                            $detailData['detail_code'] = $detailCode;
                        }
                        $purchaseOrder->details()->create($detailData);
                    }
                }
            }

            // Update commission slips
            if (isset($data['commission_slips']) && is_array($data['commission_slips'])) {
                // Delete existing commission slips
                $purchaseOrder->commissionSlips()->delete();
                
                // Create new commission slips
                foreach ($data['commission_slips'] as $slipData) {
                    if (!empty($slipData['recipient_name']) || !empty($slipData['bank'])) {
                        $purchaseOrder->commissionSlips()->create($slipData);
                    }
                }
            }

            // Handle file uploads
            if ($request->hasFile('customer_po_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('purchase_orders/' . $purchaseOrder->id . '/customer_po/');

                foreach ($request->file('customer_po_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $purchaseOrder->customer_po_file ?? [];
                    $purchaseOrder->customer_po_file = array_merge($existingFiles, $uploadedFiles);
                    $purchaseOrder->save();
                }
            }

            if ($request->hasFile('nameplate_file')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('purchase_orders/' . $purchaseOrder->id . '/nameplate/');

                foreach ($request->file('nameplate_file') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $purchaseOrder->nameplate_file ?? [];
                    $purchaseOrder->nameplate_file = array_merge($existingFiles, $uploadedFiles);
                    $purchaseOrder->save();
                }
            }

            return to_route('cms.purchase_order.show', $purchaseOrder->id)->with('success', __('notifySuccess'));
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

    public function getQuoteRequests(): JsonResponse
    {
        try {
            $saleId = request()->get('sale_id', null);
            $customerId = request()->get('customer_id', null);
            
            $query = QuoteRequest::whereIn('status', [
                QuoteRequestStatus::QUOTED_TO_CUSTOMER->value,
                QuoteRequestStatus::PO_RECEIVED->value
            ])->with(['customer', 'sale']);
            
            if ($saleId) {
                $query->where('sale_id', $saleId);
            }
            
            if ($customerId) {
                $query->where('customer_id', $customerId);
            }
            
            $quoteRequests = $query->get();
            
            $data = $quoteRequests->map(function ($quoteRequest) {
                return [
                    'id' => $quoteRequest->id,
                    'text' => $quoteRequest->code . ' - ' . ($quoteRequest->customer->name ?? ''),
                ];
            });
            
            return response()->json([
                'results' => $data,
                'pagination' => ['more' => false]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'results' => [],
                'pagination' => ['more' => false]
            ], 500);
        }
    }

    public function getQuoteRequestDetails(): JsonResponse
    {
        try {
            $quoteRequestIds = request()->get('quote_request_ids', []);
            
            if (empty($quoteRequestIds) || !is_array($quoteRequestIds)) {
                return response()->json(['details' => []]);
            }
            
            $quoteRequestIds = array_filter($quoteRequestIds);
            
            // Get quote requests with selected_inter_id
            $quoteRequests = QuoteRequest::whereIn('id', $quoteRequestIds)
                ->get();
            
            $details = collect();
            
            foreach ($quoteRequests as $quoteRequest) {
                $detailQuery = QuoteRequestDetail::where('quote_request_id', $quoteRequest->id);
                
                // Nếu đã chọn inter, chỉ lấy chi tiết của inter đó
                if ($quoteRequest->selected_inter_id) {
                    $detailQuery->where('inter_id', $quoteRequest->selected_inter_id);
                }
                
                $quoteDetails = $detailQuery->with(['quoteRequest', 'brand', 'inter'])->get();
                
                // Load quote request brand nếu cần
                $quoteRequest->load('brand');
                
                // Lấy các detail gốc (inter_id = null) để fallback brand_id
                $originalDetails = QuoteRequestDetail::where('quote_request_id', $quoteRequest->id)
                    ->whereNull('inter_id')
                    ->with('brand')
                    ->get()
                    ->keyBy('code');
                
                foreach ($quoteDetails as $detail) {
                    // Nếu detail không có brand, tìm từ detail gốc có cùng code
                    if (!$detail->brand_id && $detail->code) {
                        $originalDetail = $originalDetails->get($detail->code);
                        if ($originalDetail && $originalDetail->brand_id) {
                            $detail->brand_id = $originalDetail->brand_id;
                            $detail->setRelation('brand', $originalDetail->brand);
                        } elseif ($quoteRequest->brand_id) {
                            // Fallback: lấy từ quote request
                            $detail->brand_id = $quoteRequest->brand_id;
                            $detail->setRelation('brand', $quoteRequest->brand);
                        }
                    } elseif (!$detail->brand_id && $quoteRequest->brand_id) {
                        // Nếu không có code hoặc không tìm thấy detail gốc, lấy từ quote request
                        $detail->brand_id = $quoteRequest->brand_id;
                        $detail->setRelation('brand', $quoteRequest->brand);
                    }
                }
                
                $details = $details->merge($quoteDetails);
            }
            
            $data = $details->map(function ($detail) {
                return [
                    'quote_request_detail_id' => $detail->id,
                    'quote_request_detail_code' => $detail->detail_code ?? $detail->code ?? '',
                    'quote_request_id' => $detail->quoteRequest ? $detail->quoteRequest->id : '',
                    'quote_request_code' => $detail->quoteRequest ? $detail->quoteRequest->code : '',
                    'inter_id' => $detail->inter_id ?? '',
                    'inter_name' => $detail->inter ? ($detail->inter->code . ' - ' . $detail->inter->fullname) : '',
                    'product_description' => $detail->inter_description ?? $detail->sale_description ?? '',
                    'invoice_name_sales' => '',
                    'brand_id' => $detail->brand_id ?? '',
                    'brand_name' => $detail->brand ? $detail->brand->name : '',
                    'origin' => $detail->origin ?? '',
                    'unit' => $detail->unit ?? '',
                    'quoted_quantity' => $detail->quantity ?? 0,
                    'customer_order_quantity' => $detail->quantity ?? 0,
                    'currency' => $detail->currency ?? '',
                    'manager_currency' => $detail->manager_currency ?? '',
                    'net_unit_price' => $detail->final_unit_price ?? 0,
                    'total_net_unit_price' => $detail->total_leader ?? 0,
                    'po_unit_price' => '',
                    'total_po_unit_price' => '',
                    'delivery_time' => $detail->delivery_time_ddp ?? '',
                    'com_percent' => '',
                    'com_vnd' => '',
                    'total_com' => '',
                    'sale_note' => $detail->sale_note ?? '',
                ];
            });
            
            return response()->json(['details' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['details' => []], 500);
        }
    }

    /**
     * Sale bấm "Đặt hàng" - chuyển trạng thái sang RESERVE_FOR_PO
     * Được gọi từ form create khi bấm nút "Đặt hàng"
     */
    public function confirmOrder($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Sale hoặc Leader Sale mới được bấm đặt hàng
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được bấm khi đang ở trạng thái mới tạo (null hoặc chưa có status)
            if ($purchaseOrder->status && $purchaseOrder->status !== PurchaseOrderStatus::RESERVE_FOR_PO) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::RESERVE_FOR_PO;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Đặt chỗ cho PO']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Sale bấm "Xác nhận đặt hàng" - chuyển trạng thái sang WAITING_SALE_LEADER_APPROVAL
     */
    public function saleConfirmOrder($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Sale mới được xác nhận
            if (!$currentAdmin || $currentAdmin->role !== AdminRole::SALE) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được xác nhận khi đang ở trạng thái RESERVE_FOR_PO
            if ($purchaseOrder->status !== PurchaseOrderStatus::RESERVE_FOR_PO) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::WAITING_SALE_LEADER_APPROVAL;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Chờ Sale Leader duyệt']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Sale Leader hoặc Admin bấm "Duyệt đơn hàng" - chuyển trạng thái sang WAITING_ADMIN_APPROVAL
     */
    public function leaderApprove($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Leader Sale hoặc Admin được duyệt
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::LEADER_SALE, AdminRole::ADMIN])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được duyệt khi đang ở trạng thái WAITING_SALE_LEADER_APPROVAL
            if ($purchaseOrder->status !== PurchaseOrderStatus::WAITING_SALE_LEADER_APPROVAL) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::WAITING_ADMIN_APPROVAL;
            $purchaseOrder->sale_leader_approved_at = now()->toDateString();
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Chờ Admin duyệt']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Sale Leader hoặc Admin bấm "Hủy" - chuyển trạng thái sang SALE_LEADER_REJECTED
     */
    public function leaderReject($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Leader Sale hoặc Admin được hủy
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::LEADER_SALE, AdminRole::ADMIN])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được hủy khi đang ở trạng thái WAITING_SALE_LEADER_APPROVAL
            if ($purchaseOrder->status !== PurchaseOrderStatus::WAITING_SALE_LEADER_APPROVAL) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::SALE_LEADER_REJECTED;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã hủy đơn đặt hàng']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Admin bấm "AD xác nhận đặt hàng" - chuyển trạng thái sang WAITING_ACCOUNTANT_APPROVAL
     */
    public function adminApprove($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Admin mới được duyệt
            if (!$currentAdmin || $currentAdmin->role !== AdminRole::ADMIN) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được duyệt khi đang ở trạng thái WAITING_ADMIN_APPROVAL
            if ($purchaseOrder->status !== PurchaseOrderStatus::WAITING_ADMIN_APPROVAL) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::WAITING_ACCOUNTANT_APPROVAL;
            $purchaseOrder->ceo_approved_at = now()->toDateString(); // Lưu ngày admin duyệt
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Chờ Kế toán duyệt']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Kế toán bấm "Duyệt" - chuyển trạng thái sang INTER_ASSIGNED_ORDER
     */
    public function accountantApprove($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Admin hoặc Accountant mới được duyệt
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::ADMIN, AdminRole::ACCOUNTANT])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được duyệt khi đang ở trạng thái WAITING_ACCOUNTANT_APPROVAL
            if ($purchaseOrder->status !== PurchaseOrderStatus::WAITING_ACCOUNTANT_APPROVAL) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            // Validate dữ liệu đầu vào
            $request = request();
            $advanceAmount = $request->input('advance_payment_amount');
            $advanceDate = $request->input('advance_payment_date');
            $remainingNote = $request->input('remaining_payment_note');

            if (!$advanceAmount || !$advanceDate) {
                return response()->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin TT tạm ứng'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::INTER_ASSIGNED_ORDER;
            $purchaseOrder->accountant_approved_at = now()->toDateString();
            $purchaseOrder->advance_payment_amount = $advanceAmount;
            $purchaseOrder->advance_payment_date = $advanceDate;
            $purchaseOrder->remaining_payment_note = $remainingNote;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Phân Inter đặt hàng']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Inter bấm "Lưu" - lưu thông tin tracking number, booking number mà không đổi status
     */
    public function interSave($id, Request $request): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Inter mới được lưu
            if (!$currentAdmin || $currentAdmin->role !== AdminRole::INTER) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được lưu khi đang ở trạng thái INTER_ASSIGNED_ORDER hoặc ORDERING
            $statusValue = $purchaseOrder->status instanceof PurchaseOrderStatus ? $purchaseOrder->status->value : $purchaseOrder->status;
            $allowedStatuses = [PurchaseOrderStatus::INTER_ASSIGNED_ORDER->value, PurchaseOrderStatus::ORDERING->value];
            if (!in_array($statusValue, $allowedStatuses)) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            // Cập nhật details với tracking_number và booking_number (Inter chỉ được lưu 2 trường này)
            $savedCount = 0;
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $detailData) {
                    // Kiểm tra id hợp lệ (không null, không rỗng, và là số)
                    if (isset($detailData['id']) && !empty($detailData['id']) && is_numeric($detailData['id'])) {
                        $detail = PurchaseOrderDetail::find($detailData['id']);
                        if ($detail && $detail->purchase_order_id == $purchaseOrder->id) {
                            $updated = false;
                            
                            // Inter chỉ được lưu tracking_number và booking_number
                            if (isset($detailData['tracking_number'])) {
                                $detail->tracking_number = $detailData['tracking_number'];
                                $updated = true;
                            }
                            if (isset($detailData['booking_number'])) {
                                $detail->booking_number = $detailData['booking_number'];
                                $updated = true;
                            }
                            
                            if ($updated) {
                                $detail->save();
                                $savedCount++;
                            }
                        }
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Đã lưu thành công']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Inter bấm "Xác nhận" - chuyển trạng thái sang INTER_CONFIRMED hoặc ORDERING
     */
    public function interConfirm($id, Request $request): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Inter mới được xác nhận
            if (!$currentAdmin || $currentAdmin->role !== AdminRole::INTER) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được xác nhận khi đang ở trạng thái INTER_ASSIGNED_ORDER
            if ($purchaseOrder->status !== PurchaseOrderStatus::INTER_ASSIGNED_ORDER) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            // Cập nhật details với tracking_number, booking_number và invoice_name_sales (Inter chỉ được lưu 3 trường này)
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $detailData) {
                    if (isset($detailData['id']) && !empty($detailData['id']) && is_numeric($detailData['id'])) {
                        $detail = PurchaseOrderDetail::find($detailData['id']);
                        if ($detail && $detail->purchase_order_id == $purchaseOrder->id) {
                            // Inter chỉ được lưu tracking_number, booking_number và invoice_name_sales
                            if (isset($detailData['tracking_number'])) {
                                $detail->tracking_number = $detailData['tracking_number'];
                            }
                            if (isset($detailData['booking_number'])) {
                                $detail->booking_number = $detailData['booking_number'];
                            }
                            if (isset($detailData['invoice_name_sales'])) {
                                $detail->invoice_name_sales = $detailData['invoice_name_sales'];
                            }
                            $detail->save();
                        }
                    }
                }
            }

            $purchaseOrder->status = PurchaseOrderStatus::ORDERING;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Đang đặt hàng']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Lưu tổng số tiền COM (hoa hồng) cho phiếu hoa hồng
     */
    public function saveTotalComAmount($id, Request $request): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Kiểm tra quyền: Sale, Leader Sale, Admin, Accountant được phép lưu
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE, AdminRole::ADMIN, AdminRole::ACCOUNTANT])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Validate request
            $request->validate([
                'slip_id' => 'required|exists:Domains\PurchaseOrder\Models\CommissionSlip,id',
                'total_com_amount' => 'nullable|numeric|min:0'
            ]);

            $slip = CommissionSlip::find($request->slip_id);
            
            if (!$slip || $slip->purchase_order_id != $purchaseOrder->id) {
                return response()->json(['success' => false, 'message' => 'Phiếu hoa hồng không hợp lệ'], 400);
            }

            // Lưu total_com_amount (không tính toán, chỉ lưu giá trị nhập vào)
            $slip->total_com_amount = $request->total_com_amount ?: null;
            $slip->save();

            return response()->json(['success' => true, 'message' => 'Đã lưu tổng số tiền COM thành công']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Inter bấm "Đã nhập kho" - chuyển trạng thái sang STOCKED
     */
    public function interStock($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Inter mới được bấm đã nhập kho
            if (!$currentAdmin || $currentAdmin->role !== AdminRole::INTER) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được bấm khi đang ở trạng thái ORDERING
            if ($purchaseOrder->status !== PurchaseOrderStatus::ORDERING) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::STOCKED;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã chuyển trạng thái sang Đã nhập kho']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Sale yêu cầu xuất hóa đơn - chuyển trạng thái sang SALES_REQUEST_INVOICE
     */
    public function saleRequestInvoice($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Sale mới được yêu cầu xuất hóa đơn
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được yêu cầu khi đã nhập kho
            if ($purchaseOrder->status !== PurchaseOrderStatus::STOCKED) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::SALES_REQUEST_INVOICE;
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã yêu cầu xuất hóa đơn']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    public function getPurchaseOrderNumbers(Request $request): JsonResponse
    {
        try {
            $term = $request->get('q', '');
            $query = PurchaseOrder::select('id', 'po_number')
                ->whereNotNull('po_number');
            
            if ($term) {
                $query->where('po_number', 'like', '%' . $term . '%');
            }
            
            $purchaseOrders = $query->orderBy('po_number')->limit(50)->get();
            
            $results = $purchaseOrders->map(function($purchaseOrder) {
                return [
                    'id' => $purchaseOrder->po_number,
                    'text' => $purchaseOrder->po_number
                ];
            });
            
            return response()->json([
                'results' => $results
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'results' => []
            ]);
        }
    }

    /**
     * Admin/Accountant đánh dấu hoàn thành - chuyển trạng thái sang COMPLETED
     */
    public function markCompleted($id): JsonResponse
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Admin hoặc Accountant mới được đánh dấu hoàn thành
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::ADMIN, AdminRole::ACCOUNTANT])) {
                return response()->json(['success' => false, 'message' => 'Không có quyền thực hiện'], 403);
            }

            // Chỉ được đánh dấu hoàn thành khi đã yêu cầu xuất hóa đơn hoặc đã xuất hóa đơn
            $statusValue = $purchaseOrder->status instanceof PurchaseOrderStatus ? $purchaseOrder->status->value : $purchaseOrder->status;
            if (!in_array($statusValue, [PurchaseOrderStatus::SALES_REQUEST_INVOICE->value, PurchaseOrderStatus::INVOICE_ISSUED->value])) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
            }

            $purchaseOrder->status = PurchaseOrderStatus::COMPLETED;
            $purchaseOrder->completed_date = now()->toDateString();
            $purchaseOrder->save();

            return response()->json(['success' => true, 'message' => 'Đã đánh dấu hoàn thành']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Kế toán: Chuyển đến trang tạo công nợ với PO đã chọn
     */
    public function createDebt($id)
    {
        try {
            $purchaseOrder = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            // Chỉ Admin hoặc Accountant mới được thêm công nợ
            if (!$currentAdmin || !in_array($currentAdmin->role, [AdminRole::ADMIN, AdminRole::ACCOUNTANT])) {
                abort(403, 'Không có quyền thực hiện');
            }

            // Chỉ được thêm công nợ khi ở trạng thái SALES_REQUEST_INVOICE hoặc INVOICE_ISSUED
            $statusValue = $purchaseOrder->status instanceof PurchaseOrderStatus ? $purchaseOrder->status->value : $purchaseOrder->status;
            if (!in_array($statusValue, [PurchaseOrderStatus::SALES_REQUEST_INVOICE->value, PurchaseOrderStatus::INVOICE_ISSUED->value])) {
                abort(400, 'Trạng thái không hợp lệ');
            }

            // Redirect đến trang tạo công nợ với PO đã chọn
            return redirect()->route('cms.debt.create', ['po_id' => $purchaseOrder->id]);
        } catch (\Throwable $th) {
            abort(500, $th->getMessage());
        }
    }

    public function statistics(): View
    {
        $currentAdmin = get_auth_admin();
        $brands = \Domains\Brand\Models\Brand::all();
        
        return view('cms.purchase_orders.statistics')
            ->with('pageTitle', 'Báo cáo thống kê - ' . $this->getTitlePrefix())
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Đơn đặt hàng'), route('cms.purchase_order.index'))->add(trans('Báo cáo thống kê')))
            ->with('brands', $brands);
    }

    public function getStatisticsData(Request $request): JsonResponse
    {
        try {
            $year = $request->input('year', now()->year);
            $fromMonth = $request->input('from_month');
            $toMonth = $request->input('to_month');
            $fromMonthDonut2 = $request->input('from_month_donut2');
            $toMonthDonut2 = $request->input('to_month_donut2');
            $fromMonthDonut3 = $request->input('from_month_donut3');
            $toMonthDonut3 = $request->input('to_month_donut3');
            $brandId = $request->input('brand_id');
            $saleId = $request->input('sale_id');

            $currentAdmin = get_auth_admin();
            
            // Base query
            $query = PurchaseOrder::with(['sale', 'customer', 'details'])
                ->whereYear('order_date', $year);

            // Filter by sale if user is SALE or LEADER_SALE (not for ADMIN or SUPER_ADMIN)
            if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin() && $currentAdmin->role !== AdminRole::ADMIN) {
                if ($currentAdmin->role === AdminRole::SALE) {
                    $query->where('sale_id', $currentAdmin->id);
                } elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereIn('sale_id', $teamMemberIds);
                }
            }

            if ($saleId) {
                $query->where('sale_id', $saleId);
            }

            if ($brandId) {
                $query->whereHas('details', function($q) use ($brandId) {
                    $q->where('brand_id', $brandId);
                });
            }

            $purchaseOrders = $query->get();

            // 1. Company-wide monthly revenue and cumulative
            $monthlyRevenue = [];
            $cumulativeRevenue = [];
            $cumulativeTotal = 0;

            for ($month = 1; $month <= 12; $month++) {
                $monthStart = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
                $monthEnd = $monthStart->copy()->endOfMonth();

                $monthOrders = $purchaseOrders->filter(function($po) use ($monthStart, $monthEnd) {
                    $orderDate = \Carbon\Carbon::parse($po->order_date);
                    return $orderDate->between($monthStart, $monthEnd);
                });

                $monthTotal = 0;
                foreach ($monthOrders as $po) {
                    foreach ($po->details as $detail) {
                        $monthTotal += (float)($detail->total_po_unit_price ?? 0);
                    }
                }

                $cumulativeTotal += $monthTotal;
                $monthlyRevenue[] = $monthTotal;
                $cumulativeRevenue[] = $cumulativeTotal;
            }

            // Helper function to filter orders by month range
            $filterOrdersByMonthRange = function($orders, $fromMonth, $toMonth) {
                if (!$fromMonth || !$toMonth) {
                    return $orders;
                }
                
                $from = \Carbon\Carbon::createFromFormat('Y-m', $fromMonth)->startOfMonth();
                $to = \Carbon\Carbon::createFromFormat('Y-m', $toMonth)->endOfMonth();
                
                return $orders->filter(function($po) use ($from, $to) {
                    $orderDate = \Carbon\Carbon::parse($po->order_date);
                    return $orderDate->between($from, $to);
                });
            };

            // 2. Revenue by sales group (donut chart) - filter by fromMonth/toMonth
            $salesGroupRevenue = [];
            $salesLeaders = Admin::where('role', AdminRole::LEADER_SALE)->with('ledTeam.members')->get();
            
            $filteredOrdersForRevenue = $filterOrdersByMonthRange($purchaseOrders, $fromMonth, $toMonth);
            
            foreach ($salesLeaders as $leader) {
                $teamMemberIds = $leader->getTeamMemberIds();
                $teamOrders = $filteredOrdersForRevenue->whereIn('sale_id', $teamMemberIds);
                
                $teamRevenue = 0;
                foreach ($teamOrders as $po) {
                    foreach ($po->details as $detail) {
                        $teamRevenue += (float)($detail->total_po_unit_price ?? 0);
                    }
                }
                
                if ($teamRevenue > 0) {
                    $salesGroupRevenue[] = [
                        'name' => $leader->fullname ?? $leader->code,
                        'revenue' => $teamRevenue
                    ];
                }
            }

            // 3. PO count by sales group - filter by fromMonthDonut2/toMonthDonut2
            $salesGroupCount = [];
            $filteredOrdersForCount = $filterOrdersByMonthRange($purchaseOrders, $fromMonthDonut2, $toMonthDonut2);
            
            foreach ($salesLeaders as $leader) {
                $teamMemberIds = $leader->getTeamMemberIds();
                $teamPOCount = $filteredOrdersForCount->whereIn('sale_id', $teamMemberIds)->count();
                
                if ($teamPOCount > 0) {
                    $salesGroupCount[] = [
                        'name' => $leader->fullname ?? $leader->code,
                        'count' => $teamPOCount
                    ];
                }
            }

            // 4. PO count by customer type - filter by fromMonthDonut3/toMonthDonut3
            $customerTypeCount = [];
            $customerTypes = \Domains\Core\Enums\CustomerType::cases();
            $filteredOrdersForCustomerType = $filterOrdersByMonthRange($purchaseOrders, $fromMonthDonut3, $toMonthDonut3);
            
            foreach ($customerTypes as $type) {
                $typeCount = $filteredOrdersForCustomerType->filter(function($po) use ($type) {
                    return $po->customer && $po->customer->type && $po->customer->type->value === $type->value;
                })->count();
                
                if ($typeCount > 0) {
                    $customerTypeCount[] = [
                        'name' => $type->label(),
                        'count' => $typeCount
                    ];
                }
            }

            // 5. Statistics by individual sales staff
            $salesStats = [];
            
            // Determine which sales to show based on current admin role
            $salesToShow = collect();
            
            if ($currentAdmin) {
                if ($currentAdmin->checkIsSuperAdmin() || $currentAdmin->role === AdminRole::ADMIN) {
                    // Admin sees all sales
                    $salesToShow = Admin::whereIn('role', [AdminRole::SALE, AdminRole::LEADER_SALE])->with('team')->get();
                } elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                    // Leader sees themselves and their team members
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $salesToShow = Admin::whereIn('id', $teamMemberIds)
                        ->whereIn('role', [AdminRole::SALE, AdminRole::LEADER_SALE])
                        ->with('team')
                        ->get();
                } elseif ($currentAdmin->role === AdminRole::SALE) {
                    // Sale only sees themselves
                    $salesToShow = collect([$currentAdmin]);
                }
            } else {
                // If no admin, show all (fallback)
                $salesToShow = Admin::whereIn('role', [AdminRole::SALE, AdminRole::LEADER_SALE])->with('team')->get();
            }
            
            // Build leader-member mapping
            $leaderMemberMap = [];
            foreach ($salesToShow as $sale) {
                if ($sale->role === AdminRole::LEADER_SALE) {
                    $teamMemberIds = $sale->getTeamMemberIds();
                    // Only include members that are in $salesToShow
                    $teamMemberIds = array_intersect($teamMemberIds, $salesToShow->pluck('id')->toArray());
                    if (!empty($teamMemberIds)) {
                        $leaderMemberMap[$sale->id] = $teamMemberIds;
                    }
                }
            }
            
            foreach ($salesToShow as $sale) {
                // Skip if this sale is a member of a team (we'll show them under their leader)
                $isMemberOfTeam = false;
                foreach ($leaderMemberMap as $leaderId => $memberIds) {
                    if ($leaderId != $sale->id && in_array($sale->id, $memberIds)) {
                        $isMemberOfTeam = true;
                        break;
                    }
                }
                
                // Only include leaders and standalone sales (not team members)
                if ($sale->role === AdminRole::LEADER_SALE || !$isMemberOfTeam) {
                    $saleOrders = $purchaseOrders->where('sale_id', $sale->id);
                    
                    $monthlyRevenueBySale = [];
                    $monthlyCountBySale = [];
                    
                    for ($month = 1; $month <= 12; $month++) {
                        $monthStart = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
                        $monthEnd = $monthStart->copy()->endOfMonth();

                        $monthOrders = $saleOrders->filter(function($po) use ($monthStart, $monthEnd) {
                            $orderDate = \Carbon\Carbon::parse($po->order_date);
                            return $orderDate->between($monthStart, $monthEnd);
                        });

                        $monthRevenue = 0;
                        foreach ($monthOrders as $po) {
                            foreach ($po->details as $detail) {
                                $monthRevenue += (float)($detail->total_po_unit_price ?? 0);
                            }
                        }

                        $monthlyRevenueBySale[] = $monthRevenue;
                        $monthlyCountBySale[] = $monthOrders->count();
                    }

                    $totalRevenue = array_sum($monthlyRevenueBySale);
                    $totalCount = array_sum($monthlyCountBySale);

                    // For admin: always show all sales, even if no data
                    // For others: only show if has data
                    $isAdmin = $currentAdmin && ($currentAdmin->checkIsSuperAdmin() || $currentAdmin->role === AdminRole::ADMIN);
                    $shouldShow = $isAdmin || $totalRevenue > 0 || $totalCount > 0;
                    
                    if ($shouldShow) {
                        $memberIds = $leaderMemberMap[$sale->id] ?? [];
                        $members = [];
                        foreach ($memberIds as $memberId) {
                            if ($memberId != $sale->id) {
                                $member = $salesToShow->firstWhere('id', $memberId);
                                if ($member) {
                                    $memberOrders = $purchaseOrders->where('sale_id', $member->id);
                                    $memberMonthlyRevenue = [];
                                    $memberMonthlyCount = [];
                                    
                                    for ($month = 1; $month <= 12; $month++) {
                                        $monthStart = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
                                        $monthEnd = $monthStart->copy()->endOfMonth();
                                        $monthOrders = $memberOrders->filter(function($po) use ($monthStart, $monthEnd) {
                                            $orderDate = \Carbon\Carbon::parse($po->order_date);
                                            return $orderDate->between($monthStart, $monthEnd);
                                        });
                                        $monthRevenue = 0;
                                        foreach ($monthOrders as $po) {
                                            foreach ($po->details as $detail) {
                                                $monthRevenue += (float)($detail->total_po_unit_price ?? 0);
                                            }
                                        }
                                        $memberMonthlyRevenue[] = $monthRevenue;
                                        $memberMonthlyCount[] = $monthOrders->count();
                                    }
                                    
                                    $members[] = [
                                        'id' => $member->id,
                                        'name' => $member->fullname ?? $member->code,
                                        'monthly_revenue' => $memberMonthlyRevenue,
                                        'monthly_count' => $memberMonthlyCount
                                    ];
                                }
                            }
                        }
                        
                        $salesStats[] = [
                            'id' => $sale->id,
                            'name' => $sale->fullname ?? $sale->code,
                            'is_leader' => $sale->role === AdminRole::LEADER_SALE,
                            'monthly_revenue' => $monthlyRevenueBySale,
                            'monthly_count' => $monthlyCountBySale,
                            'total_revenue' => $totalRevenue,
                            'total_count' => $totalCount,
                            'members' => $members
                        ];
                    }
                }
            }

            // 6. Statistics by brand
            $brandStats = [];
            $brands = \Domains\Brand\Models\Brand::all();
            
            foreach ($brands as $brand) {
                $brandOrders = $purchaseOrders->filter(function($po) use ($brand) {
                    return $po->details->contains(function($detail) use ($brand) {
                        return $detail->brand_id == $brand->id;
                    });
                });

                $monthlyRevenueByBrand = [];
                
                for ($month = 1; $month <= 12; $month++) {
                    $monthStart = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
                    $monthEnd = $monthStart->copy()->endOfMonth();

                    $monthOrders = $brandOrders->filter(function($po) use ($monthStart, $monthEnd) {
                        $orderDate = \Carbon\Carbon::parse($po->order_date);
                        return $orderDate->between($monthStart, $monthEnd);
                    });

                    $monthRevenue = 0;
                    foreach ($monthOrders as $po) {
                        foreach ($po->details as $detail) {
                            if ($detail->brand_id == $brand->id) {
                                $monthRevenue += (float)($detail->total_po_unit_price ?? 0);
                            }
                        }
                    }

                    $monthlyRevenueByBrand[] = $monthRevenue;
                }

                $totalRevenue = array_sum($monthlyRevenueByBrand);

                if ($totalRevenue > 0) {
                    $brandStats[] = [
                        'id' => $brand->id,
                        'name' => $brand->name,
                        'monthly_revenue' => $monthlyRevenueByBrand,
                        'total_revenue' => $totalRevenue
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'monthly_revenue' => $monthlyRevenue,
                    'cumulative_revenue' => $cumulativeRevenue,
                    'sales_group_revenue' => $salesGroupRevenue,
                    'sales_group_count' => $salesGroupCount,
                    'customer_type_count' => $customerTypeCount,
                    'sales_stats' => $salesStats,
                    'brand_stats' => $brandStats,
                    'year' => $year
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $query = $this->repository->getQueryBuilder()->with(['sale', 'customer', 'quoteRequest', 'details']);
            
            // Apply same filters as DataTable
            $currentAdmin = get_auth_admin();
            if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
                if ($currentAdmin->role === AdminRole::SALE) {
                    $query->where('sale_id', $currentAdmin->id);
                } elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereIn('sale_id', $teamMemberIds);
                } elseif ($currentAdmin->role === AdminRole::INTER) {
                    $query->whereHas('quoteRequest', function($q) use ($currentAdmin) {
                        $q->where(function($subQ) use ($currentAdmin) {
                            $subQ->where(function($selectedQ) use ($currentAdmin) {
                                $selectedQ->whereNotNull('selected_inter_id')
                                    ->where('selected_inter_id', $currentAdmin->id);
                            })
                            ->orWhere(function($listQ) use ($currentAdmin) {
                                $listQ->whereNull('selected_inter_id')
                                    ->whereHas('inters', function($interQ) use ($currentAdmin) {
                                        $interQ->where('admin_id', $currentAdmin->id);
                                    });
                            });
                        });
                    });
                } elseif ($currentAdmin->role === AdminRole::LEADER_INTER) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereHas('quoteRequest', function($q) use ($teamMemberIds) {
                        $q->where(function($subQ) use ($teamMemberIds) {
                            $subQ->where(function($selectedQ) use ($teamMemberIds) {
                                $selectedQ->whereNotNull('selected_inter_id')
                                    ->whereIn('selected_inter_id', $teamMemberIds);
                            })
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
            if ($request->has('filter_po_number') && $request->get('filter_po_number')) {
                $query->where('po_number', 'like', '%' . $request->get('filter_po_number') . '%');
            }
            if ($request->has('filter_customer') && $request->get('filter_customer')) {
                $query->where('customer_id', $request->get('filter_customer'));
            }
            if ($request->has('filter_brand') && $request->get('filter_brand')) {
                $query->whereHas('details', function($q) use ($request) {
                    $q->where('brand_id', $request->get('filter_brand'));
                });
            }
            
            $filename = 'don-dat-hang-' . date('YmdHis') . '.xlsx';
            
            return Excel::download(new PurchaseOrderExport($query), $filename);
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }
}

