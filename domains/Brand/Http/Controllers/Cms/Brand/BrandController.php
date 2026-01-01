<?php

namespace Domains\Brand\Http\Controllers\Cms\Brand;

use Domains\Admin\Models\Admin;
use Domains\Brand\DataTables\BrandDataTable;
use Domains\Brand\Http\Requests\Brand\BrandRequest;
use Domains\Brand\Models\Brand;
use Domains\Brand\Repositories\Brand\BrandRepositoryInterface;
use Domains\Core\Enums\AdminRole;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function __construct(
        public BrandRepositoryInterface $repository
    ) {
    }

    public function index(BrandDataTable $datatable): View|JsonResponse
    {
        return $datatable->render('cms.brands.index', [
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Hãng'))
        ]);
    }

    public function create(): View
    {
        $interAdmins = Admin::whereIn('role', [
            AdminRole::INTER->value,
            AdminRole::LEADER_INTER->value
        ])->get();

        return view('cms.brands.create')
            ->with('pageTitle', trans('Thêm Hãng'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Hãng'), route('cms.brand.index'))->add(trans('Thêm')))
            ->with('interAdmins', $interAdmins);
    }

    public function store(BrandRequest $request)
    {
        try {
            $data = $request->validated();

            $brand = $this->repository->create($data['brand']);

            if ($brand && isset($data['admin_ids']) && !empty($data['admin_ids'])) {
                $brand->admins()->sync($data['admin_ids']);
            }

            if ($brand) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.brand.edit', $brand->id)->with('success', __('notifySuccess'))
                    : to_route('cms.brand.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function edit($id): View
    {
        $brand = $this->repository->findOrFail($id);
        
        // Get all INTER role admins
        $interAdmins = Admin::whereIn('role', [
            AdminRole::INTER->value,
            AdminRole::LEADER_INTER->value
        ])->get();

        return view('cms.brands.edit')
            ->with('pageTitle', trans('Sửa Hãng'))
            ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Hãng'), route('cms.brand.index'))->add(trans('Sửa')))
            ->with('brand', $brand)
            ->with('interAdmins', $interAdmins)
            ->with('selectedAdminIds', $brand->admins->pluck('id')->toArray());
    }

    public function update(BrandRequest $request)
    {
        try {
            $data = $request->validated();
            $id = $data['id'];

            $brand = $this->repository->update($id, $data['brand']);

            if ($brand && isset($data['admin_ids'])) {
                $brand->admins()->sync($data['admin_ids'] ?? []);
            }

            if ($brand) {
                return $request->input('submitter') == 'save'
                    ? to_route('cms.brand.edit', $brand->id)->with('success', __('notifySuccess'))
                    : to_route('cms.brand.index')->with('success', __('notifySuccess'));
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
        $search = request()->get('q', '');
        $brands = Brand::query();
        
        if ($search) {
            $brands->where('name', 'like', '%' . $search . '%');
        }
        
        $brands = $brands->get();
        $data = $brands->map(function ($brand) {
            return [
                'id' => $brand->id,
                'text' => $brand->name,
            ];
        });
        
        return response()->json([
            'results' => $data,
            'pagination' => ['more' => false]
        ]);
    }

    public function getInters($id): JsonResponse
    {
        $brand = Brand::with('admins')->find($id);
        
        if (!$brand) {
            return response()->json(['inters' => []]);
        }
        
        $inters = $brand->admins->map(function ($admin) {
            return [
                'id' => $admin->id,
                'code' => $admin->code ?? '',
                'fullname' => $admin->fullname,
            ];
        });
        
        return response()->json(['inters' => $inters]);
    }
}

