@accessroute('cms.purchase_order.show')
    <a href="{{ route('cms.purchase_order.show', $id) }}">{{ $po_number ?? '' }}</a>
@elseaccessroute
    <span>{{ $po_number ?? '' }}</span>
@endaccessroute

