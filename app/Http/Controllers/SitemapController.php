<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Content;

class SitemapController extends Controller
{
    public function index()
    {
        $companies     = Company::approved()->select('slug', 'updated_at')->get();
        $videos        = Content::videos()->select('id', 'updated_at', 'published_at')->get();
        $announcements = Content::announcements()->select('id', 'updated_at', 'published_at')->get();

        return response()
            ->view('sitemap', compact('companies', 'videos', 'announcements'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
