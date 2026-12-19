<figure class="quote">
    <blockquote>{{ $t->quote }}</blockquote>
    <figcaption>
        @if ($t->photo)
            <img src="{{ \App\Support\Media::url($t->photo) }}" alt="" loading="lazy">
        @else
            <span class="initials">{{ \Illuminate\Support\Str::of($t->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
        @endif
        <span><b>{{ $t->name }}</b>@if ($t->role)<small>{{ $t->role }}</small>@endif</span>
    </figcaption>
</figure>
