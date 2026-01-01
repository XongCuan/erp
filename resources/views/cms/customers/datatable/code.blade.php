@if(get_auth_admin() && get_auth_admin()->checkRouteNameAccessOrSuperAdmin('cms.customer.edit'))
    <a href="{{ route('cms.customer.show', $id) }}">{{ $code }}</a>
@else
    <span>{{ $code }}</span>
@endif