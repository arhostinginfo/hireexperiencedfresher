{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach(['home', 'jobs.index', 'jobs.fresher', 'jobs.experienced', 'companies.index', 'about', 'contact', 'candidate.register', 'company.register'] as $r)
    <url><loc>{{ route($r) }}</loc><changefreq>daily</changefreq></url>
@endforeach
@foreach($jobs as $job)
    <url><loc>{{ route('jobs.show', $job) }}</loc><lastmod>{{ $job->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach($companies as $company)
    <url><loc>{{ route('companies.show', $company) }}</loc><lastmod>{{ $company->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
