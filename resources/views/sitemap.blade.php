<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($paths as $path)
    <url>
        <loc>{{ url($path) }}</loc>
    </url>
@endforeach
@foreach ($projects as $project)
    <url>
        <loc>{{ url('/projects/'.$project->slug) }}</loc>
        @if ($project->updated_at)
            <lastmod>{{ $project->updated_at->toAtomString() }}</lastmod>
        @endif
    </url>
@endforeach
</urlset>
