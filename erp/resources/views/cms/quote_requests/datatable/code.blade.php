@accessroute('cms.quote_request.show')
    <a href="{{ route('cms.quote_request.show', $id) }}">{{ $code ?? '' }}</a>
@elseaccessroute
    <span>{{ $code ?? '' }}</span>
@endaccessroute

