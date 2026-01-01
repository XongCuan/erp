<div class="col-12 col-md-9">
    <div class="card">
        <div class="row card-body">
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Email')</label>
                    <x-core-input-email name="admin[email]" :value="old('admin.email')" :required="true" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Họ và tên')</label>
                    <x-core-input name="admin[fullname]" :value="old('admin.fullname')" :required="true"
                        :placeholder="__('fullname')" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Mật khẩu')</label>
                    <x-core-input-password name="admin[password]" :required="true" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Nhập lại mật khẩu')</label>
                    <x-core-input-password name="admin[password_confirmation]" :required="true"
                        data-parsley-equalto="input[name='admin[password]']"
                        data-parsley-equalto-message="{{ trans('passwordMismatch') }}" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Số điện thoại')</label>
                    <x-core-input-phone name="admin[phone]" :value="old('admin.phone')" :required="true" />
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label for="" class="form-label">@lang('Vai trò'):</label>
                    <x-core-select name="admin[role]" :value="old('admin.role')">
                        <option value="">@lang('Chọn vai trò')</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}">{{ $role->description() }}</option>
                        @endforeach
                    </x-core-select>                </div>
            </div>
        </div>
    </div>
</div>