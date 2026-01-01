@extends('cms.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                    <x-core-form class="block-double-click" :action="route('cms.profile.update')" type="put" enctype="multipart/form-data" :validate="true">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">@lang('Tên đăng nhập'):</label>
                                <x-core-input name="username" :value="$auth->username" :required="true" placeholder="{{ __('Tên đăng nhập') }}"/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">@lang('Họ và tên'):</label>
                                <x-core-input name="fullname" :value="$auth->fullname" :required="true" placeholder="{{ __('Họ và tên') }}"/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">@lang('Số điện thoại'):</label>
                                <x-core-input-phone name="phone" :value="$auth->phone" :required="true" />
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">@lang('Cập nhật')</button>
                            </div>
                        </div>
                    </div>
                    </x-core-form>
                    
                    {{-- Hiển thị thông tin team nếu là leader --}}
                    @if($team)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">@lang('Thông tin Team')</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">@lang('Tên Team'):</label>
                                <div class="form-control-plaintext">{{ $team->name }}</div>
                            </div>
                            @if($team->members->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">@lang('Thành viên Team'):</label>
                                <div class="list-group">
                                    @foreach($team->members as $member)
                                    <div class="list-group-item">
                                        <div class="d-flex align-items-center">
                                            <span class="badge {{ $member->role ? $member->role->badge() : 'bg-secondary text-secondary-fg' }} me-2">{{ $member->code ?? '-' }}</span>
                                            <span>{{ $member->fullname }}</span>
                                            @if($member->phone)
                                                <span class="text-muted ms-2">({{ $member->phone }})</span>
                                            @endif
                                            @if($member->email)
                                                <span class="text-muted ms-2">{{ $member->email }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                @lang('Chưa có thành viên nào trong team')
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
