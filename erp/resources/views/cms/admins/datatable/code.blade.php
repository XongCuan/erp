@accessroute('cms.admin.edit')
    <a href="{{ route('cms.admin.edit', $id) }}">{{ $code ?? '' }}</a>
@elseaccessroute
    <span>{{ $code ?? '' }}</span>
@endaccessroute

