<?php

namespace App\Http\Controllers;
use App\Job;
use App\JobApply;
use App\FavouriteJob;
use App\Company;
use App\Cms;
use App\FunctionalArea;
use App\Industry;

use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $functionalAreas = FunctionalArea::pluck('functional_area');
    
        $content = view('sitemap', [
            'jobs' => Job::all(),
            'companies' => Company::all(),
            'functionalAreas' => FunctionalArea::all(),
            'industries' => Industry::all(),
        ]);
    
        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

}
