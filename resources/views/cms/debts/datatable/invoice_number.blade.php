@accessroute('cms.debt.show')
    <a href="{{ route('cms.debt.show', $id) }}">{{ $invoice_number ?? '' }}</a>
@elseaccessroute
    <span>{{ $invoice_number ?? '' }}</span>
@endaccessroute

