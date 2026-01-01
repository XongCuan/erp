<?php

namespace Domains\Customer\Http\Controllers\Cms\Customer;

use Domains\Customer\DataTables\CustomerDataTable;
use Domains\Customer\Http\Requests\Customer\CustomerRequest;
use Domains\Customer\Models\Customer;
use Domains\Customer\Repositories\Customer\CustomerRepositoryInterface;
use Domains\PaymentMethod\Models\PaymentMethod;
use Domains\Core\Enums\AdminRole;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        public CustomerRepositoryInterface $repository
    ) {
    }

    public function index(CustomerDataTable $datatable): View|JsonResponse
    {
        return $datatable->render('cms.customers.index', [
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Khách hàng'))
        ]);
    }

    public function create(): View
    {
        return view('cms.customers.create')
            ->with('pageTitle', trans('Thêm Khách hàng'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Khách hàng'), route('cms.customer.index'))->add(trans('Thêm')))
            ->with('paymentMethods', PaymentMethod::all());
    }

    public function store(CustomerRequest $request)
    {
        try {
            $data = $request->validated();
            
            if (empty($data['customer']['code'])) {
                $data['customer']['code'] = Utilities::generateCode(
                    Customer::class,
                    'KH',
                    'code',
                    6
                );
            }
            
            $currentAdmin = get_auth_admin();
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $data['customer']['sale_id'] = $currentAdmin->id;
            }

            $customer = $this->repository->create($data['customer']);

            if ($customer && isset($data['contacts']) && is_array($data['contacts'])) {
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['fullname'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            if ($customer) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.customer.edit', $customer->id)->with('success', __('notifySuccess'))
                    : to_route('cms.customer.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function show($id): View
    {
        $customer = $this->repository->findOrFail($id);
        $customer->load(['sale', 'contacts']);

        return view('cms.customers.show')
            ->with('pageTitle', trans('Khách hàng') . ' - ' . ($customer->short_name ?? $customer->name))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Khách hàng'), route('cms.customer.index'))->add(trans('Xem')))
            ->with('customer', $customer);
    }

    public function edit($id): View
    {
        $customer = $this->repository->findOrFail($id);

        return view('cms.customers.edit')
            ->with('pageTitle', trans('Sửa Khách hàng'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Khách hàng'), route('cms.customer.index'))->add(trans('Sửa')))
            ->with('customer', $customer)
            ->with('paymentMethods', PaymentMethod::all());
    }

    public function update(CustomerRequest $request)
    {
        try {
            $data = $request->validated();
            $id = $data['id'] ?? null;
            
            if (!$id) {
                return Utilities::responseBack(error: true, msg: 'ID is required');
            }

            $customer = $this->repository->update($id, $data['customer']);

            if ($customer && isset($data['contacts']) && is_array($data['contacts'])) {
                $customer->contacts()->delete();
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['fullname'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            if ($customer) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.customer.edit', $customer->id)->with('success', __('notifySuccess'))
                    : to_route('cms.customer.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function delete($id)
    {
        try {
            $this->repository->delete($id);
            return Utilities::responseBack();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }

    public function getList(): JsonResponse
    {
        $currentAdmin = get_auth_admin();
        $search = request()->get('q', '');
        $saleId = request()->get('sale_id', null);
        $customers = Customer::query();
        
        // Filter by sale_id if provided
        if ($saleId) {
            $customers->where('sale_id', $saleId);
        } else {
            // Apply role-based filtering if no sale_id provided
            if ($currentAdmin && in_array($currentAdmin->role, [AdminRole::SALE, AdminRole::LEADER_SALE])) {
                $customers->where('sale_id', $currentAdmin->id);
            } elseif ($currentAdmin && in_array($currentAdmin->role, [AdminRole::INTER, AdminRole::LEADER_INTER])) {
                $customers->whereRaw('1 = 0'); // No customers for Inter
            }
        }
        
        if ($search) {
            $customers->where('name', 'like', '%' . $search . '%');
        }
        
        $customers = $customers->get();
        $data = $customers->map(function ($customer) {
            return [
                'id' => $customer->id,
                'text' => $customer->name,
            ];
        });
        
        return response()->json([
            'results' => $data,
            'pagination' => ['more' => false]
        ]);
    }

    public function getContacts($id): JsonResponse
    {
        try {
            $customer = $this->repository->findOrFail($id);
            $contacts = $customer->contacts()->where('status', true)->get();
            
            $data = $contacts->map(function ($contact) {
                return [
                    'id' => $contact->id,
                    'fullname' => $contact->fullname,
                    'phone' => $contact->phone ?? '',
                    'account_number' => $contact->account_number ?? '',
                    'bank' => $contact->bank ?? '',
                    'position' => $contact->position ?? '',
                ];
            });
            
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json([], 500);
        }
    }
}

