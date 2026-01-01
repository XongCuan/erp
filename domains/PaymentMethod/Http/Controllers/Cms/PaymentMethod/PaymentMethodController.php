<?php

namespace Domains\PaymentMethod\Http\Controllers\Cms\PaymentMethod;

use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Domains\PaymentMethod\DataTables\PaymentMethodDataTable;
use Domains\PaymentMethod\Http\Requests\PaymentMethod\PaymentMethodRequest;
use Domains\PaymentMethod\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function __construct(
        public PaymentMethodRepositoryInterface $repository
    ) {
    }

    public function index(PaymentMethodDataTable $datatable): View|JsonResponse
    {
        return $datatable->render('cms.payment_methods.index', [
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Phương thức thanh toán'))
        ]);
    }

    public function create(): View
    {
        return view('cms.payment_methods.create')
            ->with('pageTitle', trans('Thêm Phương thức thanh toán'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Phương thức thanh toán'), route('cms.payment_method.index'))->add(trans('Thêm')));
    }

    public function store(PaymentMethodRequest $request)
    {
        try {
            $data = $request->validated();

            $paymentMethod = $this->repository->create($data['payment_method']);

            if ($paymentMethod) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.payment_method.edit', $paymentMethod->id)->with('success', __('notifySuccess'))
                    : to_route('cms.payment_method.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function edit($id): View
    {
        $paymentMethod = $this->repository->findOrFail($id);

        return view('cms.payment_methods.edit')
            ->with('pageTitle', trans('Sửa Phương thức thanh toán'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Phương thức thanh toán'), route('cms.payment_method.index'))->add(trans('Sửa')))
            ->with('paymentMethod', $paymentMethod);
    }

    public function update(PaymentMethodRequest $request)
    {
        try {
            $data = $request->validated();
            $id = $data['id'];

            $paymentMethod = $this->repository->update($id, $data['payment_method']);

            if ($paymentMethod) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.payment_method.edit', $paymentMethod->id)->with('success', __('notifySuccess'))
                    : to_route('cms.payment_method.index')->with('success', __('notifySuccess'));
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
            return Utilities::responseAjax();
        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }
}


