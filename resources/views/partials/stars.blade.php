@php
    $rating = (int) ($rating ?? 0);
    $iconSize = $iconSize ?? 'text-sm';
@endphp
<span class="inline-flex items-center gap-0.5 text-amber-400 {{ $iconSize }}" aria-label="{{ $rating }} out of 5 stars">
    @for($i = 1; $i <= 5; $i++)
        <i class="{{ $i <= $rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
    @endfor
</span>
