<a href="{{ $project->url() }}" class="work-card">
    <span class="work-thumb {{ $project->image ? 'has-img' : '' }}">
        @if ($project->image)<img src="{{ \App\Support\Media::url($project->image) }}" alt="" loading="lazy">@endif
        <b>{{ $project->client }}</b>
    </span>
    @if ($project->what_we_did)<small>{{ $project->what_we_did }}</small>@endif
</a>
