<div class="col-12 col-md-9">
    <div class="card">
        <div class="row card-body">
            <!-- Email Address -->
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Email')</label>
                    <x-core-input-email name="admin[email]" :value="$admin->email" :required="true" />
                </div>
            </div>
            <!-- Fullname -->
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Họ và tên')</label>
                    <x-core-input name="admin[fullname]" :value="$admin->fullname" :required="true" :placeholder="__('Họ và tên')" />
                </div>
            </div>
            <!-- new password -->
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Mật khẩu')</label>
                    <x-core-input-password name="admin[password]" />
                </div>
            </div>
            <!-- new password confirmation-->
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Nhập lại mật khẩu')</label>
                    <x-core-input-password name="admin[password_confirmation]"
                        data-parsley-equalto="input[name='admin[password]']"
                        data-parsley-equalto-message="{{ __('passwordMismatch') }}" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Số điện thoại')</label>
                    <x-core-input-phone name="admin[phone]" :value="$admin->phone" :required="true" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label for="" class="form-label">@lang('Vai trò'):</label>
                    <x-core-select name="admin[role]" :value="old('admin.role', $admin->role?->value)">
                        <option value="">@lang('Chọn vai trò')</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" {{ $admin->role?->value == $role->value ? 'selected' : '' }}>{{ $role->description() }}</option>
                        @endforeach
                    </x-core-select>
                </div>
            </div>
        </div>
    </div>
</div>
