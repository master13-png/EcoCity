<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach(['/','about','volunteer','events'] as $url)
        <url><loc>{{ url($url) }}</loc></url>
    @endforeach
    @foreach(rows('events')->where('status','!=','draft')->cursor() as $event)
        <url>
            <loc>{{ url("events/$event->id") }}</loc>
            <lastmod>{{ substr($event->updated_at,0,10) }}</lastmod>
        </url>
    @endforeach
</urlset>
