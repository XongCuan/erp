<?php

namespace Domains\Admin\Http\Controllers\Cms\Admin;

use Domains\Admin\DataTables\AdminDataTable;
use Domains\Admin\Http\Requests\Admin\AdminRequest;
use Domains\Admin\Models\Admin;
use Domains\Admin\Repositories\Admin\AdminRepositoryInterface;
use Domains\Core\Enums\AdminRole;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        public AdminRepositoryInterface $repository
    )
    {
    }

    public function index(AdminDataTable $datatable): View|JsonResponse
    {
        return $datatable->render('cms.admins.index', [
            'breadcrumb' => $this->breadcrumb()->addByUrl(trans('Danh sách Admin'))
        ]);
    }

    public function create(): View
    {
        return view('cms.admins.create')
        ->with('pageTitle', trans('Thêm Admin'))
        ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Admin'), route('cms.admin.index'))->add(trans('Thêm')))
        ->with('roles', AdminRole::cases());
    }

    public function store(AdminRequest $request)
    {
        try {

            $data = $request->validated();

            if (empty($data['admin']['code'])) {
                $data['admin']['code'] = Utilities::generateCode(
                    Admin::class,
                    'AD',
                    'code',
                    6
                );
            }

            $admin = $this->repository->create($data['admin']);

            if($admin)
            {
                return $request->input('submitter') == 'save' 
                    ? to_route('cms.admin.edit', $admin->id)->with('success', __('notifySuccess')) 
                    : to_route('cms.admin.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {

            // throw $th;
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function edit($id): View
    {
        $admin = $this->repository->findOrFail($id);
        
        return view('cms.admins.edit')
        ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Admin'), route('cms.admin.index'))->add(trans('Edit')))
        ->with('admin', $admin)
        ->with('roles', AdminRole::cases());
    }

    public function update(AdminRequest $request)
    {
        try {

            $data = $request->validated();

            $admin = $this->repository->update($request->id, $data['admin']);

            if($admin)
            {
                return $request->input('submitter') == 'save' 
                    ? Utilities::responseBack()
                    : Utilities::toRoute('cms.admin.index');
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {

            // throw $th;

            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function delete($id)
    {
        try {
            
            $this->repository->delete($id);

            if(request()->ajax())
            {
                return Utilities::responseAjax();
            }
            
            return Utilities::toRoute('cms.admin.index');

        } catch (\Throwable $th) {

            //throw $th;

            if(request()->ajax())
            {
                return Utilities::responseAjax(error: true, msg: $th->getMessage());
            }

            return Utilities::responseBack(error: true, msg: $th->getMessage());
        }
    }
}