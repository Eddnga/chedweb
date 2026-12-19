{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($urls as [$loc, $updated, $images])
<url><loc>{{ $loc }}</loc>@if ($updated)<lastmod>{{ \Illuminate\Support\Carbon::parse($updated)->toAtomString() }}</lastmod>@endif
@foreach ($images as $image)<image:image><image:loc>{{ $image }}</image:loc></image:image>@endforeach
</url>
@endforeach
</urlset>
