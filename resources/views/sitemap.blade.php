<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/login') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/company-login') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/login/employer/google') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/login/employer/facebook') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/login/employer/twitter') }}</loc>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>{{ url('/search-jobs') }}</loc>
        <priority>1.0</priority>
    </url>

    @foreach($jobs as $job)
        <url>
            <loc>{{ url('/job/' . $job->slug ) }}</loc>
            <priority>0.8</priority>
        </url>
    @endforeach

    @foreach($companies as $company)
        <url>
            <loc>{{ url('/company/' . $company->slug ) }}</loc>
            <priority>0.8</priority>
        </url>
    @endforeach
    
    @foreach($functionalAreas as $functionalArea)
        <url>
            <loc>{{ url('/search-jobs/jobs-in-' . $functionalArea->slug ) }}</loc>
            <priority>0.8</priority>
        </url>
    @endforeach
    
    @foreach($industries as $industry)
        <url>
            <loc>{{ url('/search-jobs/jobs-in-' . $industry->slug ) }}</loc>
            <priority>0.8</priority>
        </url>
    @endforeach


</urlset>
