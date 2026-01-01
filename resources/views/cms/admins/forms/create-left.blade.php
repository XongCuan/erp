<div class="col-12 col-md-9">
    <div class="card">
        <div class="row card-body">
            <div class="col-md-6 col-12">
                <div class="mb-3">
                    <label class="form-label">@lang('Tên đăng nhập')</label>
                    <x-core-input name="admin[username]" :value="old('admin.username')"
                        :placeholder="__('Để trống sẽ tự động lấy từ email')" />
                </div>
            </div>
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
                    <x-core-select name="admin[role]" :value="old('admin.role')" id="admin_role">
                        <option value="">@lang('Chọn vai trò')</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}">{{ $role->description() }}</option>
                        @endforeach
                    </x-core-select>
                </div>
            </div>
            
            {{-- Team section - chỉ hiển thị khi chọn LEADER_SALE hoặc LEADER_INTER --}}
            <div class="col-12" id="team_section" style="display: none;">
                <div class="mb-3">
                    <label class="form-label">@lang('Tên Team')</label>
                    <x-core-input name="team_name" :value="old('team_name')" :placeholder="__('Tên team (để trống sẽ tự động lấy tên của lead)')" />
                </div>
                
                <div class="mb-3" id="sale_team_members" style="display: none;">
                    <label class="form-label">@lang('Chọn thành viên Sale')</label>
                    <select name="team_member_ids[]" id="team_member_ids_sale" class="form-select select2-bs5" multiple>
                        @foreach ($saleMembers ?? [] as $member)
                            <option value="{{ $member->id }}">{{ $member->code }} - {{ $member->fullname }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3" id="inter_team_members" style="display: none;">
                    <label class="form-label">@lang('Chọn thành viên Inter')</label>
                    <select name="team_member_ids[]" id="team_member_ids_inter" class="form-select select2-bs5" multiple>
                        @foreach ($interMembers ?? [] as $member)
                            <option value="{{ $member->id }}">{{ $member->code }} - {{ $member->fullname }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

@push('libs-css')
    <link href="{{ asset('/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet">
@endpush

@push('libs-js')
    <script src="{{ asset('/libs/select2/js/select2.min.js') }}"></script>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        const roleSelect = $('#admin_role');
        const teamSection = $('#team_section');
        const saleTeamMembers = $('#sale_team_members');
        const interTeamMembers = $('#inter_team_members');
        const saleSelect = $('#team_member_ids_sale');
        const interSelect = $('#team_member_ids_inter');
        
        function toggleTeamSection() {
            const role = roleSelect.val();
            const isLeaderSale = role === '4'; // LEADER_SALE
            const isLeaderInter = role === '5'; // LEADER_INTER
            
            if (isLeaderSale || isLeaderInter) {
                teamSection.show();
                if (isLeaderSale) {
                    saleTeamMembers.show();
                    interTeamMembers.hide();
                    if (interSelect.length) {
                        interSelect.attr('name', '');
                        if (interSelect.data('select2')) {
                            interSelect.select2('destroy');
                        }
                    }
                    if (saleSelect.length) {
                        saleSelect.attr('name', 'team_member_ids[]');
                        if (!saleSelect.data('select2')) {
                            saleSelect.select2({
                                placeholder: '@lang('Chọn thành viên Sale')',
                                language: "vi",
                                theme: 'bootstrap-5',
                                allowClear: true
                            });
                        }
                    }
                } else if (isLeaderInter) {
                    saleTeamMembers.hide();
                    interTeamMembers.show();
                    if (saleSelect.length) {
                        saleSelect.attr('name', '');
                        if (saleSelect.data('select2')) {
                            saleSelect.select2('destroy');
                        }
                    }
                    if (interSelect.length) {
                        interSelect.attr('name', 'team_member_ids[]');
                        if (!interSelect.data('select2')) {
                            interSelect.select2({
                                placeholder: '@lang('Chọn thành viên Inter')',
                                language: "vi",
                                theme: 'bootstrap-5',
                                allowClear: true
                            });
                        }
                    }
                }
            } else {
                teamSection.hide();
                saleTeamMembers.hide();
                interTeamMembers.hide();
                if (saleSelect.length && saleSelect.data('select2')) {
                    saleSelect.select2('destroy');
                    saleSelect.attr('name', '');
                }
                if (interSelect.length && interSelect.data('select2')) {
                    interSelect.select2('destroy');
                    interSelect.attr('name', '');
                }
            }
        }
        
        roleSelect.on('change', toggleTeamSection);
        toggleTeamSection(); // Check on page load
    });
</script>
@endpush