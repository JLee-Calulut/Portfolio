<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * XML sitemap: the home page plus every published project.
     */
    public function index(): Response
    {
        $paths = ['/'];

        $projects = Project::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()
            ->view('sitemap', compact('paths', 'projects'))
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Environment-aware robots.txt pointing crawlers at the sitemap.
     */
    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Disallow:',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
