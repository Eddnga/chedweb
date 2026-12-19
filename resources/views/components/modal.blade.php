@props(['id', 'title', 'subtitle' => null, 'icon' => 'plus', 'size' => '', 'open' => false])
{{-- A pop-up window. Open it with any button that has data-open="{{ $id }}". --}}
<dialog id="{{ $id }}" class="modal {{ $size }}" aria-labelledby="{{ $id }}-title" @if ($open) data-open-now @endif>
    <div class="modal-head">
        <span class="ico">{!! \App\Support\Icons::admin($icon) !!}</span>
        <div><h2 id="{{ $id }}-title">{{ $title }}</h2>@if ($subtitle)<p>{{ $subtitle }}</p>@endif</div>
        <button type="button" class="icon-btn" data-close aria-label="Close">{!! \App\Support\Icons::admin('x', 16) !!}</button>
    </div>
    {{ $slot }}
</dialog>
