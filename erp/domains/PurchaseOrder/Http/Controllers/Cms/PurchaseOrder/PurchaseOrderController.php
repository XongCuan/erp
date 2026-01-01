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
use Domains\QuoteRequest\Models\QuoteRequest;
use Domains\QuoteRequest\Models\QuoteRequestDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
        $saleAdmins = Admin::whereIn('role', [
            AdminRole::SALE->value,
            AdminRole::LEADER_SALE->value
        ])->get();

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
            ->with('quoteRequests', $quoteRequests);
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

        // Sale chỉ thấy đơn của mình, LeaderSale thấy tất cả
        if ($currentAdmin && $currentAdmin->role === AdminRole::SALE) {
            if ($purchaseOrder->sale_id !== $currentAdmin->id) {
                abort(403);
            }
        }

        $purchaseOrder->load(['sale', 'customer', 'quoteRequest', 'details.brand', 'details.inter', 'details.quoteRequest', 'commissionSlips']);

        $saleAdmins = Admin::whereIn('role', [
            AdminRole::SALE->value,
            AdminRole::LEADER_SALE->value
        ])->get();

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
                    'quote_request_id' => $detail->quoteRequest ? $detail->quoteRequest->id : '',
                    'inter_id' => $detail->inter_id ?? '',
                    'inter_name' => $detail->inter ? ($detail->inter->code . ' - ' . $detail->inter->fullname) : '',
                    'product_description' => $detail->inter_description ?? $detail->sale_description ?? '',
                    'invoice_name_sales' => '',
                    'brand_id' => $detail->brand_id ?? '',
                    'origin' => $detail->origin ?? '',
                    'unit' => $detail->unit ?? '',
                    'quoted_quantity' => $detail->quantity ?? 0,
                    'customer_order_quantity' => $detail->quantity ?? 0,
                    'currency' => $detail->currency ?? '',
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

            $purchaseOrder->status = PurchaseOrderStatus::INTER_ASSIGNED_ORDER;
            $purchaseOrder->accountant_approved_at = now()->toDateString();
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
}

