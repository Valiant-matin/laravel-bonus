<div class="position-relative">
    <img src="{{ $url }}" class="img-thumbnail" width="50" alt="">
    @if($count > 1)
        <span class="badge badge-pill badge-primary position-absolute" style="bottom: -5px; right: -5px;">
            +{{ $count - 1 }}
        </span>
    @endif
</div>