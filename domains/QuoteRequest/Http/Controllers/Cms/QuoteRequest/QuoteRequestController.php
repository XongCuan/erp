<?php

namespace Domains\QuoteRequest\Http\Controllers\Cms\QuoteRequest;

use Domains\Admin\Models\Admin;
use Domains\Brand\Models\Brand;
use Domains\Core\Enums\AdminRole;
use Domains\Core\Facades\Utilities;
use Domains\Core\Services\File\FileUploadService;
use Domains\Customer\Models\Customer;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Enums\QuoteRequestStatus;
use Domains\Unit\Models\Unit;
use Domains\QuoteRequest\DataTables\QuoteRequestDataTable;
use Domains\QuoteRequest\Http\Requests\QuoteRequest\QuoteRequestRequest;
use Domains\QuoteRequest\Models\QuoteRequest;
use Domains\QuoteRequest\Models\QuoteRequestDetail;
use Domains\QuoteRequest\Repositories\QuoteRequest\QuoteRequestRepositoryInterface;
use Domains\QuoteRequest\Exports\QuoteRequestExport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class QuoteRequestController extends Controller
{
    public function __construct(
        public QuoteRequestRepositoryInterface $repository
    ) {}

    private function getTitlePrefix(): string
    {
        $currentAdmin = get_auth_admin();
        if ($currentAdmin && $currentAdmin->role) {
            return match ($currentAdmin->role) {
                AdminRole::SALE => 'YÊU CẦU BÁO GIÁ_SALE',
                AdminRole::LEADER_SALE => 'YÊU CẦU BÁO GIÁ_SALE_MANAGER',
                AdminRole::ADMIN => 'YÊU CẦU BÁO GIÁ_MANAGER',
                AdminRole::INTER => 'YÊU CẦU BÁO GIÁ_INTER',
                AdminRole::LEADER_INTER => 'YÊU CẦU BÁO GIÁ_INTER_MANAGER',
                default => 'YÊU CẦU BÁO GIÁ_SALE',
            };
        }
        return 'YÊU CẦU BÁO GIÁ_SALE'; // Default fallback
    }

    public function index(QuoteRequestDataTable $datatable): View|JsonResponse
    {
        $brands = Brand::all();
        $customers = Customer::all();
        $statuses = QuoteRequestStatus::cases();
        
        return $datatable->render('cms.quote_requests.index', [
            'pageTitle' => $this->getTitlePrefix(),
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Yêu cầu báo giá')),
            'brands' => $brands,
            'customers' => $customers,
            'statuses' => $statuses,
        ]);
    }

    public function create(): View
    {
        $currentAdmin = get_auth_admin();
        
        // Lấy danh sách inter admins - LeaderInter chỉ thấy team mình
        $interAdminsQuery = Admin::whereIn('role', [
            AdminRole::INTER->value,
            AdminRole::LEADER_INTER->value
        ]);
        if ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_INTER) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            $interAdminsQuery->whereIn('id', $teamMemberIds);
        }
        $interAdmins = $interAdminsQuery->get();

        $brands = Brand::all();
        $customers = Customer::all();
        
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
        
        $units = Unit::all();

        return view('cms.quote_requests.create')
            ->with('pageTitle', 'Nhập mới ' . $this->getTitlePrefix())
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Yêu cầu báo giá'), route('cms.quote_request.index'))->add(trans('Thêm')))
            ->with('currentAdmin', $currentAdmin)
            ->with('interAdmins', $interAdmins)
            ->with('brands', $brands)
            ->with('customers', $customers)
            ->with('saleAdmins', $saleAdmins)
            ->with('units', $units);
    }

    public function store(QuoteRequestRequest $request)
    {
        try {
            $data = $request->validated();

            if (empty($data['quote_request']['code'])) {
                $data['quote_request']['code'] = Utilities::generateCode(
                    QuoteRequest::class,
                    'ENQ',
                    'code',
                    5
                );
            }

            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['quote_request']['sale_id'] = $currentAdmin->id;
            }

            $brandId = $data['quote_request']['brand_id'] ?? null;
            $assignedInterIds = [];
            if ($brandId) {
                $brand = Brand::with('admins')->find($brandId);
                if ($brand && $brand->admins->isNotEmpty()) {
                    $data['quote_request']['status'] = QuoteRequestStatus::INTER_ASSIGNED->value;
                    $assignedInterIds = $brand->admins->pluck('id')->toArray();
                } else {
                    $data['quote_request']['status'] = QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value;
                }
            } else {
                $data['quote_request']['status'] = QuoteRequestStatus::PENDING_INTER_ASSIGNMENT->value;
            }

            $quoteRequest = $this->repository->create($data['quote_request']);

            // Lấy danh sách inter đã được phân công
            $finalAssignedInterIds = [];
            if (!empty($assignedInterIds)) {
                $finalAssignedInterIds = $assignedInterIds;
            } elseif (isset($data['inter_ids']) && is_array($data['inter_ids'])) {
                $finalAssignedInterIds = $data['inter_ids'];
            }

            if ($quoteRequest && !empty($finalAssignedInterIds)) {
                $quoteRequest->inters()->sync($finalAssignedInterIds);
            }

            if ($quoteRequest && isset($data['details']) && is_array($data['details'])) {
                foreach ($data['details'] as $detailData) {
                    if (!empty($detailData['code']) || !empty($detailData['sale_description'])) {
                        if (empty($detailData['detail_code'])) {
                            $detailData['detail_code'] = $quoteRequest->code . '_' . ($quoteRequest->details()->count() + 1);
                        }
                        
                        // Nếu đã phân inter, tạo detail cho từng inter (không tạo detail với inter_id = null)
                        if (!empty($finalAssignedInterIds)) {
                            foreach ($finalAssignedInterIds as $interId) {
                                $interDetailData = $detailData;
                                $interDetailData['inter_id'] = $interId;
                                $interDetailData['brand_id'] = $quoteRequest->brand_id ?? ($detailData['brand_id'] ?? null);
                                $quoteRequest->details()->create($interDetailData);
                            }
                        } else {
                            // Nếu chưa phân inter, mới tạo detail với inter_id = null
                            $quoteRequest->details()->create($detailData);
                        }
                    }
                }
            }

            if ($quoteRequest && $request->hasFile('attached_files')) {
                $uploadedFiles = [];
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('quote_requests/' . $quoteRequest->id . '/');

                foreach ($request->file('attached_files') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $uploadedFiles[] = $fileUploadService->getInstance();
                }

                if (!empty($uploadedFiles)) {
                    $existingFiles = $quoteRequest->attached_files ?? [];
                    $quoteRequest->attached_files = array_merge($existingFiles, $uploadedFiles);
                    $quoteRequest->save();
                }
            }

            if ($quoteRequest) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.quote_request.show', $quoteRequest->id)->with('success', __('notifySuccess'))
                    : to_route('cms.quote_request.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function show($id): View
    {
        $quoteRequest = $this->repository->findOrFail($id);
        $currentAdmin = get_auth_admin();

        // Inter chỉ thấy yêu cầu được phân cho mình
        if ($currentAdmin && $currentAdmin->role === AdminRole::INTER) {
            $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
            if (!$isAssigned) {
                abort(403);
            }
        }
        // LeaderInter chỉ thấy yêu cầu được phân cho team mình
        elseif ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_INTER) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            $isAssigned = $quoteRequest->inters()->whereIn('admin_id', $teamMemberIds)->exists();
            if (!$isAssigned) {
                abort(403);
            }
        }
        
        // Sale chỉ thấy yêu cầu của mình
        if ($currentAdmin && $currentAdmin->role === AdminRole::SALE) {
            if ($quoteRequest->sale_id !== $currentAdmin->id) {
                abort(403);
            }
        }
        // LeaderSale chỉ thấy yêu cầu của team mình
        elseif ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            if (!in_array($quoteRequest->sale_id, $teamMemberIds)) {
                abort(403);
            }
        }
        $detailsQuery = $quoteRequest->details()->with(['brand', 'inter'])->orderBy('detail_code')->orderBy('inter_id');
        
        // Inter chỉ thấy chi tiết của mình, LeaderInter thấy tất cả
        if ($currentAdmin && $currentAdmin->role === AdminRole::INTER) {
            $originalDetails = $quoteRequest->details()->whereNull('inter_id')->orderBy('detail_code')->get();
            $interDetails = $quoteRequest->details()->where('inter_id', $currentAdmin->id)->orderBy('detail_code')->get();

            if ($interDetails->isEmpty() && $originalDetails->isNotEmpty()) {
                foreach ($originalDetails as $originalDetail) {
                    QuoteRequestDetail::create([
                        'quote_request_id' => $quoteRequest->id,
                        'inter_id' => $currentAdmin->id,
                        'detail_code' => $originalDetail->detail_code,
                        'code' => $originalDetail->code,
                        'sale_description' => $originalDetail->sale_description,
                        'inter_description' => $originalDetail->inter_description,
                        'quantity' => $originalDetail->quantity,
                        'unit' => $originalDetail->unit,
                        'brand_id' => $quoteRequest->brand_id, // Lấy từ quote request
                        'origin' => $originalDetail->origin,
                        'unit_price' => $originalDetail->unit_price,
                        'total' => $originalDetail->total,
                        'currency' => $originalDetail->currency,
                        'delivery_time' => $originalDetail->delivery_time,
                        'sale_note' => $originalDetail->sale_note,
                        'sale_manager_note' => $originalDetail->sale_manager_note,
                    ]);
                }
                $details = $quoteRequest->details()->where('inter_id', $currentAdmin->id)->with(['brand', 'inter'])->orderBy('detail_code')->orderBy('inter_id')->get();
            } else {
                $details = $interDetails->load(['brand', 'inter'])->sortBy(function($item) {
                    return [$item->detail_code, $item->inter_id ?? ''];
                })->values();
            }
        } else {
            if ($currentAdmin && $currentAdmin->role === AdminRole::SALE && !$currentAdmin->isAdmin() && $quoteRequest->selected_inter_id) {
                // Sale: lấy detail của selected_inter_id, nhưng cũng cần detail gốc (inter_id = null) để lấy các thông tin ban đầu như delivery_time
                $interDetails = $detailsQuery->where('inter_id', $quoteRequest->selected_inter_id)->get();
                $originalDetails = $quoteRequest->details()->whereNull('inter_id')->with(['brand', 'inter'])->orderBy('detail_code')->get();
                
                // Merge: ưu tiên detail của inter, nhưng luôn thêm detail gốc vào collection để view có thể truy cập delivery_time
                $details = collect();
                $groupedByCode = $interDetails->groupBy('code');
                
                foreach ($groupedByCode as $code => $interDetailGroup) {
                    $details->push($interDetailGroup->first());
                }
                
                // Luôn thêm detail gốc vào collection (view sẽ tự xử lý việc hiển thị)
                foreach ($originalDetails as $originalDetail) {
                    $details->push($originalDetail);
                }
                
                $details = $details->sortBy(function($item) {
                    return [$item->detail_code, $item->inter_id ?? ''];
                })->values();
            } else {
                $details = $detailsQuery->get();
            }
        }

        $quoteRequest->load(['sale', 'brand', 'customer', 'inters', 'selectedInter']);
        
        // Tự động chọn Inter nếu chỉ có 1 Inter và chưa có selected_inter_id
        if ($quoteRequest->inters->count() === 1 && !$quoteRequest->selected_inter_id) {
            $singleInter = $quoteRequest->inters->first();
            $quoteRequest->selected_inter_id = $singleInter->id;
            $quoteRequest->save();
            // Reload để có selectedInter relationship
            $quoteRequest->load('selectedInter');
        }
        
        $quoteRequest->setRelation('details', $details);

        $brands = Brand::all();
        
        // Lấy danh sách inter admins và kiểm tra quyền phân inter
        // LeaderInter chỉ thấy team mình
        $interAdminsQuery = Admin::whereIn('role', [
            AdminRole::INTER->value,
            AdminRole::LEADER_INTER->value
        ]);
        if ($currentAdmin && $currentAdmin->role === AdminRole::LEADER_INTER) {
            $teamMemberIds = $currentAdmin->getTeamMemberIds();
            $interAdminsQuery->whereIn('id', $teamMemberIds);
        }
        $interAdmins = $interAdminsQuery->get();
        
        // Tính toán quyền/flag một lần ở controller, tránh logic nặng trong view
        $isInter = $currentAdmin && $currentAdmin->isInterOrLeaderInter();
        $isInterOnly = $currentAdmin && $currentAdmin->role === AdminRole::INTER;
        $isSaleOrLeaderSale = $currentAdmin && $currentAdmin->isSaleOrLeaderSale();
        $isLeaderOrAbove = $currentAdmin && $currentAdmin->isLeaderOrAbove();
        $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
        $isLeaderSale = $currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE;

        $canLeaderEdit = ($isLeaderOrAbove || $isSaleOrLeaderSale || $isAdmin) && in_array($quoteRequest->status, [
            QuoteRequestStatus::INTER_INPUT_PRICE,
            QuoteRequestStatus::INTER_HAS_PRICE,
            QuoteRequestStatus::REQUEST_REQUOTE,
            QuoteRequestStatus::REQUEST_SALE_CONFIRM,
        ]);
        
        // Chỉ Leader/Admin mới được edit sale_manager_note, không bao gồm Sale thường
        $canEditManagerNote = $isLeaderOrAbove && in_array($quoteRequest->status, [
            QuoteRequestStatus::INTER_INPUT_PRICE,
            QuoteRequestStatus::INTER_HAS_PRICE,
            QuoteRequestStatus::REQUEST_REQUOTE,
        ]);
        
        // Chỉ cho phép edit các cột của Leader khi KHÔNG phải ở trạng thái REQUEST_SALE_CONFIRM
        $canEditLeaderFields = $isLeaderOrAbove && in_array($quoteRequest->status, [
            QuoteRequestStatus::INTER_INPUT_PRICE,
            QuoteRequestStatus::INTER_HAS_PRICE,
            QuoteRequestStatus::REQUEST_REQUOTE,
        ]);

        $hasNoInter = $quoteRequest->inters->isEmpty();
        $canAssignInter = ($isAdmin || $isLeaderSale) && $hasNoInter;

        $canSelectInterQuote = ($isAdmin || $isLeaderSale)
            && $quoteRequest->status === QuoteRequestStatus::INTER_HAS_PRICE;

        $canSelectInterForSale = ($isAdmin || $isLeaderSale)
            && in_array($quoteRequest->status, [
                QuoteRequestStatus::INTER_INPUT_PRICE,
                QuoteRequestStatus::INTER_HAS_PRICE,
            ]);

        $canRequestRequote = $isSaleOrLeaderSale
            && $quoteRequest->status === QuoteRequestStatus::QUOTED_TO_SALE;

        $canRequestConfirm = $isInter
            && $quoteRequest->status === QuoteRequestStatus::INTER_ASSIGNED;

        // Sale, LeaderSale và Admin đều có thể trả lời confirm
        $canConfirmRequest = ($isSaleOrLeaderSale || $isAdmin)
            && $quoteRequest->status === QuoteRequestStatus::REQUEST_SALE_CONFIRM;

        $canMarkCannotQuote = ($isAdmin || $isLeaderSale) && (bool) $quoteRequest->selected_inter_id;

        $canMarkQuotedToSale = ($isAdmin || $isLeaderSale)
            && $quoteRequest->status !== QuoteRequestStatus::QUOTED_TO_SALE
            && $quoteRequest->status !== QuoteRequestStatus::QUOTED_TO_CUSTOMER
            && ($quoteRequest->selected_inter_id
                || $quoteRequest->status === QuoteRequestStatus::REQUEST_REQUOTE);

        $canMarkPOReceived = $isSaleOrLeaderSale
            && in_array($quoteRequest->status, [
                QuoteRequestStatus::QUOTED_TO_SALE,
                QuoteRequestStatus::QUOTED_TO_CUSTOMER
            ]);

        $canMarkQuotedToCustomer = $isSaleOrLeaderSale
            && $quoteRequest->status === QuoteRequestStatus::QUOTED_TO_SALE;

        $canInterConfirmReceived = $isInter
            && $quoteRequest->status === QuoteRequestStatus::SALE_CONFIRMED;

        // Cho phép Sale/LeaderSale/Admin chỉnh sửa các cột ban đầu của Sale khi ở trạng thái REQUEST_SALE_CONFIRM
        $canSaleEditOriginalFields = ($isSaleOrLeaderSale || $isAdmin)
            && $quoteRequest->status === QuoteRequestStatus::REQUEST_SALE_CONFIRM;

        $viewFlags = [
            'isInter' => $isInter,
            'isInterOnly' => $isInterOnly,
            'isSaleOrLeaderSale' => $isSaleOrLeaderSale,
            'isLeaderOrAbove' => $isLeaderOrAbove,
            'isAdmin' => $isAdmin,
            'isLeaderSale' => $isLeaderSale,
            'canLeaderEdit' => $canLeaderEdit,
            'canEditManagerNote' => $canEditManagerNote,
            'canEditLeaderFields' => $canEditLeaderFields,
            'canAssignInter' => $canAssignInter,
            'canSelectInterQuote' => $canSelectInterQuote,
            'canRequestRequote' => $canRequestRequote,
            'canRequestConfirm' => $canRequestConfirm,
            'canConfirmRequest' => $canConfirmRequest,
            'canMarkCannotQuote' => $canMarkCannotQuote,
            'canMarkQuotedToSale' => $canMarkQuotedToSale,
            'canMarkPOReceived' => $canMarkPOReceived,
            'canMarkQuotedToCustomer' => $canMarkQuotedToCustomer,
            'canInterConfirmReceived' => $canInterConfirmReceived,
            'canSaleEditOriginalFields' => $canSaleEditOriginalFields,
        ];

        return view('cms.quote_requests.show')
            ->with('pageTitle', $this->getTitlePrefix() . ' - ' . ($quoteRequest->code ?? ''))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Yêu cầu báo giá'), route('cms.quote_request.index'))->add(trans('Xem')))
            ->with('quoteRequest', $quoteRequest)
            ->with('currentAdmin', $currentAdmin)
            ->with('brands', $brands)
            ->with('interAdmins', $interAdmins)
            ->with('canAssignInter', $canAssignInter)
            ->with('canSelectInterForSale', $canSelectInterForSale)
            ->with('viewFlags', $viewFlags);
    }


    public function updateInterDetails(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();

            if (!$currentAdmin || !$currentAdmin->isInterOrLeaderInter()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }

            $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
            if (!$isAssigned) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền cập nhật yêu cầu báo giá này'
                ], 403);
            }

            $details = $request->input('details', []);

            $updatedCount = 0;
            $createdCount = 0;
            $notFoundCount = 0;

            foreach ($details as $detailData) {
                $detailId = $detailData['id'] ?? null;
                $detailCode = $detailData['detail_code'] ?? null;
                $code = $detailData['code'] ?? null;
                $detail = null;
                
                // Tìm detail đã tồn tại của inter theo ID, detail_code hoặc code
                if ($detailId) {
                    $detail = QuoteRequestDetail::where('id', $detailId)
                        ->where('quote_request_id', $quoteRequest->id)
                        ->where('inter_id', $currentAdmin->id)
                        ->first();
                }
                
                // Nếu không tìm thấy theo ID, tìm theo detail_code hoặc code
                if (!$detail) {
                    if ($detailCode) {
                        $detail = QuoteRequestDetail::where('detail_code', $detailCode)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->where('inter_id', $currentAdmin->id)
                            ->first();
                    } elseif ($code) {
                        $detail = QuoteRequestDetail::where('code', $code)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->where('inter_id', $currentAdmin->id)
                            ->first();
                    }
                }
                
                // Chỉ tạo mới nếu chưa tồn tại
                if (!$detail) {
                    $originalDetail = null;
                    
                    // Tìm detail gốc (inter_id = null) để copy
                    if ($detailCode) {
                        $originalDetail = QuoteRequestDetail::where('detail_code', $detailCode)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->whereNull('inter_id')
                            ->first();
                    } elseif ($code) {
                        $originalDetail = QuoteRequestDetail::where('code', $code)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->whereNull('inter_id')
                            ->first();
                    } elseif ($detailId) {
                        // Fallback: tìm theo ID của detail gốc
                        $originalDetail = QuoteRequestDetail::where('id', $detailId)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->whereNull('inter_id')
                            ->first();
                    }
                    
                    if ($originalDetail) {
                        // Tạo detail mới cho inter từ detail gốc (chỉ tạo 1 lần)
                        $detail = QuoteRequestDetail::create([
                            'quote_request_id' => $quoteRequest->id,
                            'inter_id' => $currentAdmin->id,
                            'detail_code' => $originalDetail->detail_code,
                            'code' => $originalDetail->code,
                            'sale_description' => $originalDetail->sale_description,
                            'inter_description' => $originalDetail->inter_description,
                            'quantity' => $originalDetail->quantity,
                            'unit' => $originalDetail->unit,
                            'brand_id' => $quoteRequest->brand_id,
                            'origin' => $originalDetail->origin,
                            'unit_price' => $originalDetail->unit_price,
                            'total' => $originalDetail->total,
                            'currency' => $originalDetail->currency,
                            'delivery_time' => $originalDetail->delivery_time,
                            'sale_note' => $originalDetail->sale_note,
                            'sale_manager_note' => $originalDetail->sale_manager_note,
                            'inter_note' => $originalDetail->inter_note,
                        ]);
                        $createdCount++;
                    }
                }
                
                if ($detail) {
                    $updateData = [];
                    if (isset($detailData['inter_description'])) {
                        $updateData['inter_description'] = $detailData['inter_description'];
                    }
                    if (isset($detailData['quantity'])) {
                        $updateData['quantity'] = $detailData['quantity'];
                    }
                    if (isset($detailData['unit'])) {
                        $updateData['unit'] = $detailData['unit'];
                    }
                    if (isset($detailData['origin'])) {
                        $updateData['origin'] = $detailData['origin'];
                    }
                    if (isset($detailData['unit_price'])) {
                        $updateData['unit_price'] = $detailData['unit_price'];
                    }
                    if (isset($detailData['total'])) {
                        $updateData['total'] = $detailData['total'];
                    }
                    if (isset($detailData['currency'])) {
                        $updateData['currency'] = $detailData['currency'];
                    }
                    if (isset($detailData['delivery_time'])) {
                        $updateData['delivery_time'] = $detailData['delivery_time'];
                    }
                    if (isset($detailData['delivery_term'])) {
                        $updateData['delivery_term'] = $detailData['delivery_term'];
                    }
                    if (isset($detailData['unit_weight_kg'])) {
                        $updateData['unit_weight_kg'] = $detailData['unit_weight_kg'];
                    }
                    if (isset($detailData['total_weight_kg'])) {
                        $updateData['total_weight_kg'] = $detailData['total_weight_kg'];
                    }
                    if (isset($detailData['gross_weight_kg'])) {
                        $updateData['gross_weight_kg'] = $detailData['gross_weight_kg'];
                    }
                    if (isset($detailData['shipping_fee_per_kg'])) {
                        $updateData['shipping_fee_per_kg'] = $detailData['shipping_fee_per_kg'];
                    }
                    if (isset($detailData['customs_fee'])) {
                        $updateData['customs_fee'] = $detailData['customs_fee'];
                    }
                    if (isset($detailData['other_fee'])) {
                        $updateData['other_fee'] = $detailData['other_fee'];
                    }
                    if (isset($detailData['inter_note'])) {
                        $updateData['inter_note'] = $detailData['inter_note'];
                    }
                    
                    if (!empty($updateData)) {
                        $detail->update($updateData);
                        $updatedCount++;
                    }
                } else {
                    $notFoundCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành công',
                'details_count' => count($details),
                'updated_count' => $updatedCount,
                'created_count' => $createdCount,
                'not_found_count' => $notFoundCount
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markInterInputPrice(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            if (!$currentAdmin || !$currentAdmin->isInterOrLeaderInter()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
            if (!$isAssigned) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền cập nhật yêu cầu báo giá này'
                ], 403);
            }
            
            // Chuyển trạng thái sang INTER_INPUT_PRICE
            $quoteRequest->status = QuoteRequestStatus::INTER_INPUT_PRICE;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển trạng thái thành Inter đã nhập giá'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function updateLeaderDetails(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            $isSaleOrLeaderSale = $currentAdmin && $currentAdmin->isSaleOrLeaderSale();
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
            
            if (!$currentAdmin || (!$currentAdmin->isLeaderOrAbove() && !$isSaleOrLeaderSale && !$isAdmin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là INTER_INPUT_PRICE, INTER_HAS_PRICE, REQUEST_REQUOTE hoặc REQUEST_SALE_CONFIRM
            if (!in_array($quoteRequest->status, [QuoteRequestStatus::INTER_INPUT_PRICE, QuoteRequestStatus::INTER_HAS_PRICE, QuoteRequestStatus::REQUEST_REQUOTE, QuoteRequestStatus::REQUEST_SALE_CONFIRM])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể cập nhật khi Inter đã nhập giá, yêu cầu báo giá lại hoặc yêu cầu Sale confirm'
                ], 403);
            }
            
            $details = $request->input('details', []);
            
            foreach ($details as $detailData) {
                $detailId = $detailData['id'] ?? null;
                if ($detailId) {
                    // Khi ở trạng thái REQUEST_SALE_CONFIRM, không filter theo selected_inter_id
                    // Vì Sale có thể cần cập nhật tất cả các detail cùng code
                    if ($quoteRequest->status === QuoteRequestStatus::REQUEST_SALE_CONFIRM) {
                        $detail = QuoteRequestDetail::where('id', $detailId)
                            ->where('quote_request_id', $quoteRequest->id)
                            ->first();
                    } else {
                        $detailQuery = QuoteRequestDetail::where('id', $detailId)
                            ->where('quote_request_id', $quoteRequest->id);
                        
                        // Nếu đã chọn inter, chỉ cập nhật detail của inter đó
                        if ($quoteRequest->selected_inter_id) {
                            $detailQuery->where('inter_id', $quoteRequest->selected_inter_id);
                        }
                        
                        $detail = $detailQuery->first();
                    }
                    
                    if ($detail) {
                        $updateData = [];
                        
                        // Các cột ban đầu của Sale (chỉ cho phép khi ở trạng thái REQUEST_SALE_CONFIRM)
                        // Chỉ được sửa: sale_description, quantity, unit, sale_note
                        if ($quoteRequest->status === QuoteRequestStatus::REQUEST_SALE_CONFIRM) {
                            $codeToUpdate = $detailData['code'] ?? $detail->code;
                            
                            // Luôn cập nhật các field được gửi lên (JavaScript luôn gửi tất cả)
                            if (isset($detailData['sale_description'])) {
                                $updateData['sale_description'] = $detailData['sale_description'];
                            }
                            if (isset($detailData['quantity'])) {
                                $updateData['quantity'] = $detailData['quantity'];
                            }
                            if (isset($detailData['unit'])) {
                                $updateData['unit'] = $detailData['unit'];
                            }
                            if (isset($detailData['sale_note'])) {
                                $updateData['sale_note'] = $detailData['sale_note'];
                            }
                            
                            // Tính lại total nếu có quantity
                            if (isset($updateData['quantity'])) {
                                $unitPrice = $detail->unit_price ?? 0;
                                $updateData['total'] = $unitPrice * $updateData['quantity'];
                            }
                            
                            // Cập nhật detail hiện tại
                            if (!empty($updateData)) {
                                $detail->update($updateData);
                                $detail->refresh();
                            }
                            
                            // Cập nhật tất cả các detail có cùng code
                            if (!empty($codeToUpdate) && !empty($updateData)) {
                                $sameCodeDetails = QuoteRequestDetail::where('quote_request_id', $quoteRequest->id)
                                    ->where('code', $codeToUpdate)
                                    ->where('id', '!=', $detail->id)
                                    ->get();
                                
                                foreach ($sameCodeDetails as $sameCodeDetail) {
                                    $sameCodeUpdateData = [];
                                    if (isset($updateData['sale_description'])) {
                                        $sameCodeUpdateData['sale_description'] = $updateData['sale_description'];
                                    }
                                    if (isset($updateData['quantity'])) {
                                        $sameCodeUpdateData['quantity'] = $updateData['quantity'];
                                    }
                                    if (isset($updateData['unit'])) {
                                        $sameCodeUpdateData['unit'] = $updateData['unit'];
                                    }
                                    if (isset($updateData['sale_note'])) {
                                        $sameCodeUpdateData['sale_note'] = $updateData['sale_note'];
                                    }
                                    // Tính lại total nếu có quantity
                                    if (isset($sameCodeUpdateData['quantity'])) {
                                        $unitPrice = $sameCodeDetail->unit_price ?? 0;
                                        $sameCodeUpdateData['total'] = $unitPrice * $sameCodeUpdateData['quantity'];
                                    }
                                    if (!empty($sameCodeUpdateData)) {
                                        $sameCodeDetail->update($sameCodeUpdateData);
                                    }
                                }
                            }
                            
                            // Bỏ qua phần tính toán của Leader vì đã xử lý xong
                            continue;
                        }
                        
                        // Các cột của Leader (chỉ cho phép khi không phải REQUEST_SALE_CONFIRM)
                        if ($quoteRequest->status !== QuoteRequestStatus::REQUEST_SALE_CONFIRM) {
                            if (isset($detailData['unit_cost'])) {
                                $updateData['unit_cost'] = $detailData['unit_cost'];
                            }
                            if (isset($detailData['input_price_plus_cost'])) {
                                $updateData['input_price_plus_cost'] = $detailData['input_price_plus_cost'];
                            }
                            if (isset($detailData['import_tax_percent'])) {
                                $updateData['import_tax_percent'] = $detailData['import_tax_percent'];
                            }
                            if (isset($detailData['import_tax'])) {
                                $updateData['import_tax'] = $detailData['import_tax'];
                            }
                            if (isset($detailData['price_with_tax'])) {
                                $updateData['price_with_tax'] = $detailData['price_with_tax'];
                            }
                            if (isset($detailData['profit_margin_percent'])) {
                                $updateData['profit_margin_percent'] = $detailData['profit_margin_percent'];
                            }
                            if (isset($detailData['final_unit_price'])) {
                                $updateData['final_unit_price'] = $detailData['final_unit_price'];
                            }
                            if (isset($detailData['quantity_leader'])) {
                                $updateData['quantity_leader'] = $detailData['quantity_leader'];
                            }
                            if (isset($detailData['total_leader'])) {
                                $updateData['total_leader'] = $detailData['total_leader'];
                            }
                            
                            // Cho phép Leader edit quantity và unit khi ở trạng thái REQUEST_REQUOTE
                            if ($quoteRequest->status === QuoteRequestStatus::REQUEST_REQUOTE) {
                                if (isset($detailData['quantity'])) {
                                    $updateData['quantity'] = $detailData['quantity'];
                                }
                                if (isset($detailData['unit'])) {
                                    $updateData['unit'] = $detailData['unit'];
                                }
                            }
                            
                            // Luôn tính lại total để đảm bảo chính xác
                            $unitPrice = $updateData['unit_price'] ?? $detail->unit_price ?? 0;
                            $quantity = $updateData['quantity'] ?? $detail->quantity ?? 0;
                            $updateData['total'] = $unitPrice * $quantity;
                            if (isset($detailData['delivery_time_exw'])) {
                                $updateData['delivery_time_exw'] = $detailData['delivery_time_exw'];
                            }
                            if (isset($detailData['delivery_time_ddp'])) {
                                $updateData['delivery_time_ddp'] = $detailData['delivery_time_ddp'];
                            }
                            // Không cho phép cập nhật inter_note và quantity khi đã chọn inter
                            // if (isset($detailData['inter_note'])) {
                            //     $updateData['inter_note'] = $detailData['inter_note'];
                            // }
                            if (isset($detailData['manager_note'])) {
                                $updateData['manager_note'] = $detailData['manager_note'];
                            }
                            if (isset($detailData['sale_manager_note'])) {
                                $updateData['sale_manager_note'] = $detailData['sale_manager_note'];
                            }
                            if (isset($detailData['manager_currency'])) {
                                $updateData['manager_currency'] = $detailData['manager_currency'];
                            }
                            if (isset($detailData['total_shipping_cost'])) {
                                $updateData['total_shipping_cost'] = $detailData['total_shipping_cost'];
                            }
                            if (isset($detailData['total_cost'])) {
                                $updateData['total_cost'] = $detailData['total_cost'];
                            }
                        }
                        
                        // Tính toán lại các giá trị tự động chỉ khi người dùng không nhập trực tiếp
                        // Nếu người dùng đã nhập trực tiếp các giá trị, giữ nguyên giá trị đó
                        if ($quoteRequest->status !== QuoteRequestStatus::REQUEST_SALE_CONFIRM) {
                            // Chỉ tính toán tự động nếu không có giá trị được nhập trực tiếp
                            if (!isset($detailData['input_price_plus_cost']) && !isset($detailData['import_tax']) && 
                                !isset($detailData['price_with_tax']) && !isset($detailData['final_unit_price']) && 
                                !isset($detailData['total_leader'])) {
                                $unitPrice = $detail->unit_price ?? 0;
                                $unitCost = $updateData['unit_cost'] ?? $detail->unit_cost ?? 0;
                                $inputPricePlusCost = $unitPrice + $unitCost;
                                $updateData['input_price_plus_cost'] = $inputPricePlusCost;
                                
                                $importTaxPercent = $updateData['import_tax_percent'] ?? $detail->import_tax_percent ?? 0;
                                $importTax = ($inputPricePlusCost * $importTaxPercent) / 100;
                                $updateData['import_tax'] = $importTax;
                                
                                $priceWithTax = $inputPricePlusCost + $importTax;
                                $updateData['price_with_tax'] = $priceWithTax;
                                
                                $profitMarginPercent = $updateData['profit_margin_percent'] ?? $detail->profit_margin_percent ?? 0;
                                $finalUnitPrice = $priceWithTax * (1 + $profitMarginPercent / 100);
                                $updateData['final_unit_price'] = $finalUnitPrice;
                                
                                // Cập nhật quantity_leader và total_leader
                                // Sử dụng quantity mới nếu có (khi ở trạng thái REQUEST_REQUOTE), nếu không thì dùng quantity cũ
                                $quantity = $updateData['quantity'] ?? $detail->quantity ?? 0;
                                $updateData['quantity_leader'] = $quantity;
                                $updateData['total_leader'] = $finalUnitPrice * $quantity;
                                
                                // Cập nhật unit_price và total (giữ nguyên logic cũ)
                                $updateData['unit_price'] = $finalUnitPrice;
                                $updateData['total'] = $finalUnitPrice * $quantity;
                            }
                        } else {
                            // Khi Sale chỉnh sửa, tính lại total dựa trên unit_price và quantity
                            $unitPrice = $updateData['unit_price'] ?? $detail->unit_price ?? 0;
                            $quantity = $updateData['quantity'] ?? $detail->quantity ?? 0;
                            $updateData['total'] = $unitPrice * $quantity;
                        }
                        
                        if (!empty($updateData)) {
                            $detail->update($updateData);
                        }
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành công'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markInterHasPrice(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Cho phép Sale/LeaderSale hoặc Inter
            $isSaleOrLeaderSale = $currentAdmin && $currentAdmin->isSaleOrLeaderSale();
            $isInter = $currentAdmin && $currentAdmin->isInterOrLeaderInter();
            
            if (!$isSaleOrLeaderSale && !$isInter) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Với Inter: kiểm tra inter có được phân cho quote request này không
            if ($isInter && $currentAdmin->role === AdminRole::INTER) {
                $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
                if (!$isAssigned) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền cập nhật yêu cầu báo giá này'
                    ], 403);
                }
            }
            
            // Chỉ cho phép khi trạng thái là INTER_INPUT_PRICE
            if ($quoteRequest->status !== QuoteRequestStatus::INTER_INPUT_PRICE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể chuyển trạng thái khi Inter đã nhập giá'
                ], 400);
            }
            
            // Chuyển trạng thái sang INTER_HAS_PRICE
            $quoteRequest->status = QuoteRequestStatus::INTER_HAS_PRICE;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển trạng thái thành Inter đã có giá',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function assignInter(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Admin hoặc Leader Sale mới được phân inter
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
            $isLeaderSale = $currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE;
            
            if (!$isAdmin && !$isLeaderSale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép phân inter khi chưa có inter nào được phân
            if ($quoteRequest->inters->isNotEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Yêu cầu báo giá này đã được phân inter'
                ], 400);
            }
            
            $interIds = $request->input('inter_ids', []);
            
            if (empty($interIds) || !is_array($interIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn ít nhất một inter'
                ], 400);
            }
            
            // Validate inter IDs
            $validInterIds = Admin::whereIn('id', $interIds)
                ->whereIn('role', [AdminRole::INTER->value, AdminRole::LEADER_INTER->value])
                ->pluck('id')
                ->toArray();
            
            if (empty($validInterIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Danh sách inter không hợp lệ'
                ], 400);
            }
            
            // Phân inter
            $quoteRequest->inters()->sync($validInterIds);
            
            if ($quoteRequest->brand_id) {
                $brand = Brand::find($quoteRequest->brand_id);
                if ($brand) {
                    $existingAdminIds = $brand->admins->pluck('id')->toArray();
                    $allAdminIds = array_unique(array_merge($existingAdminIds, $validInterIds));
                    $brand->admins()->sync($allAdminIds);
                }
            }
            
            // Cập nhật trạng thái
            $quoteRequest->status = QuoteRequestStatus::INTER_ASSIGNED;
            $quoteRequest->save();
            
            // Nếu có detail gốc (inter_id = null), phân cho từng inter
            // Inter đầu tiên: cập nhật inter_id và brand_id của detail gốc
            // Các inter còn lại: copy detail gốc và tạo mới
            $originalDetails = $quoteRequest->details()->whereNull('inter_id')->get();
            if ($originalDetails->isNotEmpty() && !empty($validInterIds)) {
                $firstInterId = $validInterIds[0];
                $remainingInterIds = array_slice($validInterIds, 1);
                
                foreach ($originalDetails as $originalDetail) {
                    // Inter đầu tiên: cập nhật detail gốc với inter_id và brand_id
                    $originalDetail->inter_id = $firstInterId;
                    $originalDetail->brand_id = $quoteRequest->brand_id ?? $originalDetail->brand_id;
                    $originalDetail->save();
                    
                    // Các inter còn lại: copy detail và tạo mới
                    foreach ($remainingInterIds as $interId) {
                        QuoteRequestDetail::create([
                            'quote_request_id' => $quoteRequest->id,
                            'inter_id' => $interId,
                            'detail_code' => $originalDetail->detail_code,
                            'code' => $originalDetail->code,
                            'sale_description' => $originalDetail->sale_description,
                            'inter_description' => $originalDetail->inter_description,
                            'quantity' => $originalDetail->quantity,
                            'unit' => $originalDetail->unit,
                            'brand_id' => $quoteRequest->brand_id ?? $originalDetail->brand_id,
                            'origin' => $originalDetail->origin,
                            'unit_price' => $originalDetail->unit_price,
                            'total' => $originalDetail->total,
                            'currency' => $originalDetail->currency,
                            'delivery_time' => $originalDetail->delivery_time,
                            'sale_note' => $originalDetail->sale_note,
                            'sale_manager_note' => $originalDetail->sale_manager_note,
                        ]);
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Phân inter thành công',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function selectInterQuote(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Admin hoặc Leader Sale
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
            $isLeaderSale = $currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE;
            
            if (!$isAdmin && !$isLeaderSale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là INTER_HAS_PRICE
            if ($quoteRequest->status !== QuoteRequestStatus::INTER_HAS_PRICE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể chọn báo giá khi Inter đã có giá'
                ], 400);
            }
            
            $interId = $request->input('inter_id');
            
            if (!$interId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn inter'
                ], 400);
            }
            
            // Validate inter ID
            $inter = Admin::where('id', $interId)
                ->whereIn('role', [AdminRole::INTER->value, AdminRole::LEADER_INTER->value])
                ->first();
            
            if (!$inter) {
                return response()->json([
                    'success' => false,
                    'message' => 'Inter không hợp lệ'
                ], 400);
            }
            
            // Kiểm tra inter có được phân cho quote request này không
            if (!$quoteRequest->inters()->where('admin_id', $interId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Inter này không được phân cho yêu cầu báo giá này'
                ], 400);
            }
            
            // Lưu selected_inter_id
            $quoteRequest->selected_inter_id = $interId;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã chọn báo giá của inter',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function requestRequote(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Sale hoặc Leader Sale
            if (!$currentAdmin || !$currentAdmin->isSaleOrLeaderSale()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là QUOTED_TO_SALE
            if ($quoteRequest->status !== QuoteRequestStatus::QUOTED_TO_SALE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể yêu cầu báo giá lại khi đã báo giá Sale'
                ], 400);
            }
            
            $message = $request->input('message', '');
            
            if (empty($message)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng nhập nội dung yêu cầu báo giá lại'
                ], 400);
            }
            
            // Lưu message và đổi trạng thái
            $quoteRequest->requote_request_message = $message;
            $quoteRequest->status = QuoteRequestStatus::REQUEST_REQUOTE;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã gửi yêu cầu báo giá lại',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function requestConfirm(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Inter hoặc Leader Inter
            if (!$currentAdmin || !$currentAdmin->isInterOrLeaderInter()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Kiểm tra inter có được phân cho quote request này không
            // Inter thường phải được phân; Leader Inter thì có thể xem tất cả nên bỏ qua check này
            if ($currentAdmin->role === AdminRole::INTER) {
                $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
                if (!$isAssigned) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền cập nhật yêu cầu báo giá này'
                    ], 403);
                }
            }
            
            // Chỉ cho phép khi trạng thái là INTER_ASSIGNED
            if ($quoteRequest->status !== QuoteRequestStatus::INTER_ASSIGNED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể yêu cầu confirm khi đã phân Inter'
                ], 400);
            }
            
            $message = $request->input('message', '');
            
            if (empty($message)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng nhập nội dung yêu cầu confirm'
                ], 400);
            }
            
            // Lưu message vào confirm_messages và đổi trạng thái
            $confirmMessages = $quoteRequest->confirm_messages ?? [];
            $confirmMessages[] = [
                'type' => 'inter_request',
                'inter_id' => $currentAdmin->id,
                'inter_name' => $currentAdmin->fullname,
                'message' => $message,
                'created_at' => now()->toDateTimeString()
            ];
            
            $quoteRequest->confirm_messages = $confirmMessages;
            $quoteRequest->status = QuoteRequestStatus::REQUEST_SALE_CONFIRM;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã gửi yêu cầu confirm',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function confirmRequest(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: Sale, Leader Sale hoặc Admin
            if (!$currentAdmin || (!$currentAdmin->isSaleOrLeaderSale() && !$currentAdmin->isAdmin())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là REQUEST_SALE_CONFIRM
            if ($quoteRequest->status !== QuoteRequestStatus::REQUEST_SALE_CONFIRM) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể confirm khi có yêu cầu confirm'
                ], 400);
            }
            
            // Lưu message vào confirm_messages và đổi trạng thái
            $confirmMessages = $quoteRequest->confirm_messages ?? [];
            $message = $request->input('message', '');
            $interId = $request->input('inter_id');

            // Upload file đính kèm (nếu có)
            $files = [];
            if ($request->hasFile('files')) {
                $fileUploadService = new FileUploadService();
                $fileUploadService->setFolder('quote_requests/' . $quoteRequest->id . '/confirm/');

                foreach ($request->file('files') as $file) {
                    $fileUploadService->setFile($file);
                    $fileUploadService->upload();
                    $files[] = $fileUploadService->getInstance();
                }
            }

            $entry = [
                'type' => 'sale_confirm',
                'sale_id' => $currentAdmin->id,
                'sale_name' => $currentAdmin->fullname,
                'message' => $message,
                'created_at' => now()->toDateTimeString()
            ];

            if ($interId) {
                $entry['inter_id'] = $interId;
            }
            if (!empty($files)) {
                $entry['files'] = $files;
            }

            $confirmMessages[] = $entry;
            
            $quoteRequest->confirm_messages = $confirmMessages;
            $quoteRequest->status = QuoteRequestStatus::SALE_CONFIRMED;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã confirm',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markCannotQuote(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Admin hoặc Leader Sale
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
            $isLeaderSale = $currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE;
            
            if (!$isAdmin && !$isLeaderSale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            $reason = $request->input('reason', '');
            
            if (empty($reason)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng nhập lý do không báo giá được'
                ], 400);
            }
            
            // Lưu lý do và đổi trạng thái
            $quoteRequest->cannot_quote_reason = $reason;
            $quoteRequest->status = QuoteRequestStatus::CANNOT_QUOTE;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã đánh dấu không báo giá được',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markQuotedToSale(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Admin hoặc Leader Sale
            $isAdmin = $currentAdmin ? $currentAdmin->isAdmin() : false;
            $isLeaderSale = $currentAdmin && $currentAdmin->role === AdminRole::LEADER_SALE;
            
            if (!$isAdmin && !$isLeaderSale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi đã chọn inter hoặc đang ở trạng thái REQUEST_REQUOTE
            if (!$quoteRequest->selected_inter_id && $quoteRequest->status !== QuoteRequestStatus::REQUEST_REQUOTE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn inter báo giá trước'
                ], 400);
            }
            
            // Đổi trạng thái
            $quoteRequest->status = QuoteRequestStatus::QUOTED_TO_SALE;
            $quoteRequest->sales_leader_quote_date = now();
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã đánh dấu đã báo giá Sale',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markQuotedToCustomer(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Sale hoặc Leader Sale
            if (!$currentAdmin || !$currentAdmin->isSaleOrLeaderSale()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là QUOTED_TO_SALE
            if ($quoteRequest->status !== QuoteRequestStatus::QUOTED_TO_SALE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể đánh dấu đã báo giá khách khi đã báo giá Sale'
                ], 400);
            }
            
            // Đổi trạng thái
            $quoteRequest->status = QuoteRequestStatus::QUOTED_TO_CUSTOMER;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã đánh dấu đã báo giá khách',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function markPOReceived(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Sale hoặc Leader Sale
            if (!$currentAdmin || !$currentAdmin->isSaleOrLeaderSale()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Chỉ cho phép khi trạng thái là QUOTED_TO_SALE hoặc QUOTED_TO_CUSTOMER
            if (!in_array($quoteRequest->status, [
                QuoteRequestStatus::QUOTED_TO_SALE,
                QuoteRequestStatus::QUOTED_TO_CUSTOMER
            ])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể đánh dấu đã có PO khi đã báo giá Sale hoặc đã báo giá khách'
                ], 400);
            }
            
            // Đổi trạng thái
            $quoteRequest->status = QuoteRequestStatus::PO_RECEIVED;
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã đánh dấu đã có PO',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function interConfirmReceived(Request $request, $id)
    {
        try {
            $quoteRequest = $this->repository->findOrFail($id);
            $currentAdmin = get_auth_admin();
            
            // Kiểm tra quyền: chỉ Inter hoặc Leader Inter
            if (!$currentAdmin || !$currentAdmin->isInterOrLeaderInter()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện thao tác này'
                ], 403);
            }
            
            // Kiểm tra inter có được phân cho quote request này không
            // Inter thường phải được phân; Leader Inter thì có thể xem tất cả nên bỏ qua check này
            if ($currentAdmin->role === AdminRole::INTER) {
                $isAssigned = $quoteRequest->inters()->where('admin_id', $currentAdmin->id)->exists();
                if (!$isAssigned) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền cập nhật yêu cầu báo giá này'
                    ], 403);
                }
            }
            
            // Chỉ cho phép khi trạng thái là SALE_CONFIRMED
            if ($quoteRequest->status !== QuoteRequestStatus::SALE_CONFIRMED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể xác nhận khi Sale đã confirm'
                ], 400);
            }
            
            $confirmed = $request->input('confirmed', true);
            
            if ($confirmed) {
                // Xác nhận confirm -> đổi về Đang lấy giá
                $quoteRequest->status = QuoteRequestStatus::GETTING_PRICE;
            } else {
                // Không confirm -> yêu cầu confirm lại
                $message = $request->input('message', '');
                
                if (empty($message)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vui lòng nhập nội dung yêu cầu confirm lại'
                    ], 400);
                }
                
                // Upload file đính kèm (nếu có)
                $files = [];
                if ($request->hasFile('files')) {
                    $fileUploadService = new FileUploadService();
                    $fileUploadService->setFolder('quote_requests/' . $quoteRequest->id . '/confirm/');

                    foreach ($request->file('files') as $file) {
                        $fileUploadService->setFile($file);
                        $fileUploadService->upload();
                        $files[] = $fileUploadService->getInstance();
                    }
                }
                
                // Lưu message vào confirm_messages
                $confirmMessages = $quoteRequest->confirm_messages ?? [];
                $entry = [
                    'type' => 'inter_request',
                    'inter_id' => $currentAdmin->id,
                    'inter_name' => $currentAdmin->fullname,
                    'message' => $message,
                    'created_at' => now()->toDateTimeString()
                ];
                
                if (!empty($files)) {
                    $entry['files'] = $files;
                }
                
                $confirmMessages[] = $entry;
                
                $quoteRequest->confirm_messages = $confirmMessages;
                $quoteRequest->status = QuoteRequestStatus::REQUEST_SALE_CONFIRM;
            }
            
            $quoteRequest->save();
            
            return response()->json([
                'success' => true,
                'message' => $confirmed ? 'Đã xác nhận confirm' : 'Đã yêu cầu confirm lại',
                'redirect' => route('cms.quote_request.show', $quoteRequest->id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function statistics(): View
    {
        return view('cms.quote_requests.statistics')
            ->with('pageTitle', 'Báo cáo thống kê - ' . $this->getTitlePrefix())
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Yêu cầu báo giá'), route('cms.quote_request.index'))->add(trans('Báo cáo thống kê')));
    }

    public function getStatisticsData(Request $request)
    {
        try {
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');

            // Nếu không có ngày, lấy 30 ngày gần nhất
            if (!$fromDate || !$toDate) {
                $toDate = now()->format('Y-m-d');
                $fromDate = now()->subDays(30)->format('Y-m-d');
            }

            // Lấy dữ liệu theo ngày
            $query = QuoteRequest::selectRaw('DATE(request_date) as date, COUNT(*) as count')
                ->whereBetween('request_date', [$fromDate, $toDate])
                ->groupBy('date')
                ->orderBy('date');

            $dailyData = $query->get();

            // Tạo mảng đầy đủ các ngày trong khoảng
            $startDate = \Carbon\Carbon::parse($fromDate);
            $endDate = \Carbon\Carbon::parse($toDate);
            $allDates = [];
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                $allDates[] = $currentDate->format('Y-m-d');
                $currentDate->addDay();
            }

            // Map dữ liệu theo ngày
            $dailyCounts = [];
            $cumulativeCounts = [];
            $cumulativeTotal = 0;

            // Lấy tổng số yêu cầu trước ngày bắt đầu để tính lũy kế
            $previousTotal = QuoteRequest::where('request_date', '<', $fromDate)->count();
            $cumulativeTotal = $previousTotal;

            foreach ($allDates as $date) {
                $dayData = $dailyData->firstWhere('date', $date);
                $count = $dayData ? (int)$dayData->count : 0;
                $cumulativeTotal += $count;

                $dailyCounts[] = $count;
                $cumulativeCounts[] = $cumulativeTotal;
            }

            // Format dates for display
            $formattedDates = array_map(function($date) {
                return \Carbon\Carbon::parse($date)->format('d/m/Y');
            }, $allDates);

            // Get quote requests in date range for donut charts
            $quoteRequests = QuoteRequest::whereBetween('request_date', [$fromDate, $toDate])->get();

            // 1. Quote requests by group/role (by leader)
            $groupCount = [];
            $salesLeaders = Admin::where('role', AdminRole::LEADER_SALE)->get();
            
            foreach ($salesLeaders as $leader) {
                $teamMemberIds = $leader->getTeamMemberIds();
                $teamCount = $quoteRequests->whereIn('sale_id', $teamMemberIds)->count();
                
                if ($teamCount > 0) {
                    $groupCount[] = [
                        'name' => $leader->fullname ?? $leader->code,
                        'count' => $teamCount
                    ];
                }
            }

            // Also include standalone sales (not in any team)
            $allTeamMemberIds = [];
            foreach ($salesLeaders as $leader) {
                $allTeamMemberIds = array_merge($allTeamMemberIds, $leader->getTeamMemberIds());
            }
            
            $standaloneSales = Admin::where('role', AdminRole::SALE)
                ->whereNotIn('id', $allTeamMemberIds)
                ->get();
            
            foreach ($standaloneSales as $sale) {
                $saleCount = $quoteRequests->where('sale_id', $sale->id)->count();
                if ($saleCount > 0) {
                    $groupCount[] = [
                        'name' => $sale->fullname ?? $sale->code,
                        'count' => $saleCount
                    ];
                }
            }

            // 2. Customer count by type
            $customerTypeCount = [];
            $customerTypes = \Domains\Core\Enums\CustomerType::cases();
            
            // Get unique customer IDs from quote requests
            $customerIds = $quoteRequests->pluck('customer_id')->unique()->filter();
            $customers = Customer::whereIn('id', $customerIds)->get();
            
            foreach ($customerTypes as $type) {
                $typeCount = $customers->filter(function($customer) use ($type) {
                    return $customer->type && $customer->type->value === $type->value;
                })->count();
                
                if ($typeCount > 0) {
                    $customerTypeCount[] = [
                        'name' => $type->label(),
                        'count' => $typeCount
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'dates' => $formattedDates,
                    'daily_counts' => $dailyCounts,
                    'cumulative_counts' => $cumulativeCounts,
                    'group_count' => $groupCount,
                    'customer_type_count' => $customerTypeCount,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getQuoteRequestCodes(Request $request): JsonResponse
    {
        try {
            $term = $request->get('q', '');
            $query = QuoteRequest::select('id', 'code')
                ->whereNotNull('code');
            
            if ($term) {
                $query->where('code', 'like', '%' . $term . '%');
            }
            
            $quoteRequests = $query->orderBy('code')->limit(50)->get();
            
            $results = $quoteRequests->map(function($quoteRequest) {
                return [
                    'id' => $quoteRequest->code,
                    'text' => $quoteRequest->code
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

    public function delete($id)
    {
        try {
            $this->repository->delete($id);

            return utilities()->responseAjax();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $query = $this->repository->getQueryBuilder()->with(['sale', 'brand', 'customer', 'inters']);
            
            // Apply same filters as DataTable
            $currentAdmin = get_auth_admin();
            if ($currentAdmin && !$currentAdmin->checkIsSuperAdmin()) {
                if ($currentAdmin->role === AdminRole::SALE) {
                    $query->where('sale_id', $currentAdmin->id);
                } elseif ($currentAdmin->role === AdminRole::LEADER_SALE) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereIn('sale_id', $teamMemberIds);
                } elseif ($currentAdmin->role === AdminRole::INTER) {
                    $query->whereHas('inters', function($q) use ($currentAdmin) {
                        $q->where('admin_id', $currentAdmin->id);
                    });
                } elseif ($currentAdmin->role === AdminRole::LEADER_INTER) {
                    $teamMemberIds = $currentAdmin->getTeamMemberIds();
                    $query->whereHas('inters', function($q) use ($teamMemberIds) {
                        $q->whereIn('admin_id', $teamMemberIds);
                    });
                }
            }
            
            // Apply filters from request
            if ($request->has('filter_code') && $request->get('filter_code')) {
                $query->where('code', 'like', '%' . $request->get('filter_code') . '%');
            }
            if ($request->has('filter_brand') && $request->get('filter_brand')) {
                $query->where('brand_id', $request->get('filter_brand'));
            }
            if ($request->has('filter_customer') && $request->get('filter_customer')) {
                $query->where('customer_id', $request->get('filter_customer'));
            }
            if ($request->has('filter_status') && $request->get('filter_status') !== '') {
                $query->where('status', $request->get('filter_status'));
            }
            
            $filename = 'yeu-cau-bao-gia-' . date('YmdHis') . '.xlsx';
            
            return Excel::download(new QuoteRequestExport($query), $filename);
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }
}
