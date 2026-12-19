<article class="product {{ $p->is_featured ? 'featured' : '' }}">
    @if ($p->eyebrow)<span class="mono" style="font-size:13px;color:var(--accent-2)">{{ $p->eyebrow }}</span>@endif
    <h3><a href="{{ $p->url() }}">{{ $p->headline ?: $p->name }}</a></h3>
    @if ($p->summary)<p>{{ $p->summary }}</p>@endif
    @if ($p->tagList())
        <div class="tags">@foreach ($p->tagList() as $tag)<span class="tag">{{ $tag }}</span>@endforeach</div>
    @endif
    @if ($p->image)<a href="{{ $p->url() }}" tabindex="-1"><img src="{{ \App\Support\Media::url($p->image) }}" alt="{{ $p->name }}" loading="lazy"></a>@endif
    <div class="product-foot">
        @if ($p->price_label)
            <div class="price"><small>From</small><b>{{ $p->price_label }}</b>@if ($p->price_note)<small>{{ $p->price_note }}</small>@endif</div>
        @endif
        <div class="actions">
            <a href="{{ $p->buttonUrl() }}" class="btn btn-md {{ $p->is_featured ? 'btn-primary' : 'btn-inverse' }}">{{ $p->button_text ?: 'Request this' }}</a>
            @if ($p->second_button_text)
                <a href="{{ $p->second_button_url ?: $p->url() . '#request' }}" class="btn btn-md btn-ghost">{{ $p->second_button_text }}</a>
            @endif
        </div>
    </div>
</article>
