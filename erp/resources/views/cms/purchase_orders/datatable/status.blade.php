@if($status)
    <span class="badge {{ $status->badge() }}">{{ $status->description() }}</span>
@endif

