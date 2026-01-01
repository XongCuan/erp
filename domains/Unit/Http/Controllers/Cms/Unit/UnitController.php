<?php

namespace Domains\Unit\Http\Controllers\Cms\Unit;

use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Domains\Unit\DataTables\UnitDataTable;
use Domains\Unit\Http\Requests\Unit\UnitRequest;
use Domains\Unit\Repositories\Unit\UnitRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function __construct(
        public UnitRepositoryInterface $repository
    ) {
    }

    public function index(UnitDataTable $datatable): View|JsonResponse
    {
        return $datatable->render('cms.units.index', [
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Đơn vị'))
        ]);
    }

    public function create(): View
    {
        return view('cms.units.create')
            ->with('pageTitle', trans('Thêm Đơn vị'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Đơn vị'), route('cms.unit.index'))->add(trans('Thêm')));
    }

    public function store(UnitRequest $request)
    {
        try {
            $data = $request->validated();

            $unit = $this->repository->create($data['unit']);

            if ($unit) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.unit.edit', $unit->id)->with('success', __('notifySuccess'))
                    : to_route('cms.unit.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function edit($id): View
    {
        $unit = $this->repository->findOrFail($id);

        return view('cms.units.edit')
            ->with('pageTitle', trans('Sửa Đơn vị'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Đơn vị'), route('cms.unit.index'))->add(trans('Sửa')))
            ->with('unit', $unit);
    }

    public function update(UnitRequest $request)
    {
        try {
            $data = $request->validated();
            $id = $data['id'];

            $unit = $this->repository->update($id, $data['unit']);

            if ($unit) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.unit.edit', $unit->id)->with('success', __('notifySuccess'))
                    : to_route('cms.unit.index')->with('success', __('notifySuccess'));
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


