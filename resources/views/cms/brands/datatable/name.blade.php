@if(get_auth_admin() && get_auth_admin()->checkRouteNameAccessOrSuperAdmin('cms.brand.edit'))
    <a href="{{ route('cms.brand.edit', $id) }}">{{ $name }}</a>
@else
    <span>{{ $name }}</span>
@endif