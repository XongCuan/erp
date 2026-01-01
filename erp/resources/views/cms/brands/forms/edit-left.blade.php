<div class="col-12 col-md-9">
    <div class="card">
        <div class="row card-body">
            <div class="col-12">
                <div class="mb-3">
                    <label class="form-label required">@lang('Tên hãng')</label>
                    <x-core-input name="brand[name]" :value="old('brand.name', $brand->name)" :required="true"
                        :placeholder="__('Nhập tên hãng')" />
                </div>
            </div>
            @php
                $currentAdmin = get_auth_admin();
                $canAssignInter = $currentAdmin && (
                    $currentAdmin->checkIsSuperAdmin() || 
                    $currentAdmin->isAdmin()
                );
            @endphp
            
            @if($canAssignInter)
            <div class="col-12">
                <div class="mb-3">
                    <label class="form-label">@lang('Phân hãng cho Inter')</label>
                    <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        @foreach ($interAdmins as $admin)
                            <label class="form-selectgroup-item flex-fill">
                                <input type="checkbox" name="admin_ids[]" value="{{ $admin->id }}" 
                                    class="form-selectgroup-input" 
                                    {{ in_array($admin->id, old('admin_ids', $selectedAdminIds)) ? 'checked' : '' }}>
                                <div class="form-selectgroup-label d-flex align-items-center p-3">
                                    <div class="me-3">
                                        <span class="form-selectgroup-check"></span>
                                    </div>
                                    <div class="flex-fill">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <strong>{{ $admin->fullname }}</strong>
                                            @if($admin->role)
                                                <span class="badge {{ $admin->role->badge() }}">{{ $admin->role->description() }}</span>
                                            @endif
                                        </div>
                                        <div class="text-muted small">{{ $admin->email }}</div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

