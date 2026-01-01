<?php

namespace Domains\Admin\Http\Controllers\Cms\Auth;

use Domains\Admin\Http\Requests\Auth\LoginRequest;
use Domains\Admin\Models\Admin;
use Domains\Core\Enums\DefaultStatus;
use Domains\Cms\Http\Controllers\Controller;
use Domains\Core\Responses\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //

    public function index(){
        return view('cms.auth.login');
    }

    public function handle(LoginRequest $request): RedirectResponse
    {
        if($this->resolve($request->validated()))
        {
            $request->session()->regenerate();
            
            return redirect()->intended(route('cms.dashboard'))->with('success', __('notifySuccess'));
        }
        return Response::responseBack(error: true, msg: __('LoginFail'));
    }

    protected function resolve($data): bool
    {
        $username = trim($data['username']);
        
        $admin = Admin::where('username', $username)->first();
        
        if (!$admin) {
            return false;
        }
        
        // Kiểm tra status - chấp nhận cả 1 (legacy) và 10 (Published)
        $publishedStatus = DefaultStatus::Published->value;
        if ($admin->status != $publishedStatus && $admin->status != 1) {
            return false;
        }
        
        // Lấy password từ attributes vì nó nằm trong $hidden
        $password = $admin->getAttributes()['password'] ?? null;
        
        if (empty($password)) {
            return false;
        }
        
        if (!Hash::check($data['password'], $password)) {
            return false;
        }
        
        Auth::guard('admin')->login($admin, true);
        return true;
    }
}
