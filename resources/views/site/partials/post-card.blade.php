<a href="{{ $post->url() }}" class="post-card">
    @if ($post->image)
        <img src="{{ \App\Support\Media::url($post->image) }}" alt="" loading="lazy">
    @else
        <span class="post-art">{!! \App\Support\Icons::svg($post->icon ?: 'pen', 56, 'currentColor', 1.6) !!}</span>
    @endif
    @if ($post->tag)<span class="mono">#{{ $post->tag }}</span>@endif
    <h3>{{ $post->title }}</h3>
    <span class="read">Read article <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
</a>
