<?php

namespace Domains\Admin\Http\Controllers\Cms\Admin;

use Domains\Admin\DataTables\AdminDataTable;
use Domains\Admin\Http\Requests\Admin\AdminRequest;
use Domains\Admin\Models\Admin;
use Domains\Admin\Models\Team;
use Domains\Admin\Repositories\Admin\AdminRepositoryInterface;
use Domains\Core\Enums\AdminRole;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Facades\Utilities;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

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
        $saleMembers = Admin::where('role', AdminRole::SALE->value)->get();
        $interMembers = Admin::where('role', AdminRole::INTER->value)->get();
        
        return view('cms.admins.create')
        ->with('pageTitle', trans('Thêm Admin'))
        ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Admin'), route('cms.admin.index'))->add(trans('Thêm')))
        ->with('roles', AdminRole::cases())
        ->with('saleMembers', $saleMembers)
        ->with('interMembers', $interMembers);
    }

    public function store(AdminRequest $request)
    {
        try {
            DB::beginTransaction();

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

            // Nếu là LEADER_SALE hoặc LEADER_INTER, tạo team và gán thành viên
            if ($admin && in_array($admin->role, [AdminRole::LEADER_SALE, AdminRole::LEADER_INTER])) {
                $teamMemberIds = $request->input('team_member_ids', []);
                $teamName = $request->input('team_name');
                
                // Nếu không có team_name, tự động lấy từ tên admin
                if (empty($teamName)) {
                    $teamName = $admin->fullname ? ($admin->fullname . ' Team') : ($admin->code . ' Team');
                }
                
                // Tạo team ngay cả khi chưa có thành viên
                $team = Team::create([
                    'name' => $teamName,
                    'type' => $admin->role === AdminRole::LEADER_SALE ? 'sale' : 'inter',
                    'leader_id' => $admin->id,
                ]);
                
                // Gán team_id cho leader
                $admin->team_id = $team->id;
                $admin->save();
                
                // Gán thành viên vào team nếu có
                if (!empty($teamMemberIds)) {
                    $team->members()->sync($teamMemberIds);
                    
                    // Cập nhật team_id cho các thành viên
                    Admin::whereIn('id', $teamMemberIds)->update(['team_id' => $team->id]);
                }
            }

            DB::commit();

            if($admin)
            {
                return $request->input('submitter') == 'save' 
                    ? to_route('cms.admin.edit', $admin->id)->with('success', __('notifySuccess')) 
                    : to_route('cms.admin.index')->with('success', __('notifySuccess'));
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            DB::rollBack();
            return Utilities::responseBack(error: true, msg: $th->getMessage(), withInput: true);
        }
    }

    public function edit($id): View
    {
        $admin = $this->repository->findOrFail($id);
        
        // Lấy danh sách SALE và INTER để chọn làm thành viên team
        $saleMembers = Admin::where('role', AdminRole::SALE->value)->get();
        $interMembers = Admin::where('role', AdminRole::INTER->value)->get();
        
        // Lấy team hiện tại và thành viên nếu là leader
        $team = null;
        $currentTeamMemberIds = [];
        if ($admin->isTeamLeader()) {
            $team = $admin->ledTeam()->with('members')->first();
            if ($team) {
                $currentTeamMemberIds = $team->members->pluck('id')->toArray();
            }
        }
        
        return view('cms.admins.edit')
        ->with('breadcrumb', $this->breadcrumb()->addByUrl(trans('Admin'), route('cms.admin.index'))->add(trans('Edit')))
        ->with('admin', $admin)
        ->with('roles', AdminRole::cases())
        ->with('saleMembers', $saleMembers)
        ->with('interMembers', $interMembers)
        ->with('team', $team)
        ->with('currentTeamMemberIds', $currentTeamMemberIds);
    }

    public function update(AdminRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $admin = $this->repository->findOrFail($request->id);

            if (empty($data['admin']['password'])) {
                unset($data['admin']['password']);
            }

            $admin = $this->repository->update($request->id, $data['admin']);

            // Nếu là LEADER_SALE hoặc LEADER_INTER, cập nhật team và thành viên
            if ($admin && in_array($admin->role, [AdminRole::LEADER_SALE, AdminRole::LEADER_INTER])) {
                $teamMemberIds = $request->input('team_member_ids', []);
                $teamName = $request->input('team_name');
                
                if (empty($teamName)) {
                    $teamName = $admin->fullname ? ($admin->fullname . ' Team') : ($admin->code . ' Team');
                }
                
                $team = $admin->ledTeam;
                
                if (!$team) {
                    // Tạo team mới nếu chưa có (ngay cả khi chưa có thành viên)
                    $team = Team::create([
                        'name' => $teamName,
                        'type' => $admin->role === AdminRole::LEADER_SALE ? 'sale' : 'inter',
                        'leader_id' => $admin->id,
                    ]);
                    $admin->team_id = $team->id;
                    $admin->save();
                } else {
                    // Cập nhật tên team nếu có thay đổi
                    if ($team->name !== $teamName) {
                        $team->name = $teamName;
                        $team->save();
                    }
                }
                
                // Lấy danh sách thành viên cũ để xóa team_id
                $oldMemberIds = $team->members->pluck('id')->toArray();
                $membersToRemove = array_diff($oldMemberIds, $teamMemberIds);
                if (!empty($membersToRemove)) {
                    Admin::whereIn('id', $membersToRemove)->update(['team_id' => null]);
                }
                
                // Cập nhật thành viên team
                $team->members()->sync($teamMemberIds);
                
                // Cập nhật team_id cho các thành viên mới
                if (!empty($teamMemberIds)) {
                    Admin::whereIn('id', $teamMemberIds)->update(['team_id' => $team->id]);
                }
            } else {
                // Nếu không còn là leader, xóa team nếu có
                if ($admin->ledTeam) {
                    $team = $admin->ledTeam;
                    $oldMemberIds = $team->members->pluck('id')->toArray();
                    Admin::whereIn('id', $oldMemberIds)->update(['team_id' => null]);
                    $team->delete();
                    $admin->team_id = null;
                    $admin->save();
                }
            }

            DB::commit();

            if($admin)
            {
                return $request->input('submitter') == 'save' 
                    ? Utilities::responseBack()
                    : Utilities::toRoute('cms.admin.index');
            }

            return Utilities::responseBack();

        } catch (\Throwable $th) {
            DB::rollBack();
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