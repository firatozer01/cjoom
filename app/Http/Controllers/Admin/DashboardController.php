<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Content;
use App\Models\User;
use App\Models\CompanyFollow;
use App\Models\Sector;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_companies'          => Company::count(),
            'approved_companies'       => Company::approved()->count(),
            'pending_companies'        => Company::where('is_approved', false)->count(),
            'verified_companies'       => Company::where('is_verified', true)->count(),
            'total_contents'           => Content::count(),
            'total_videos'             => Content::videos()->count(),
            'total_announcements'      => Content::announcements()->count(),
            'total_users'              => User::count(),
            'admin_users'              => User::where('is_admin', true)->count(),
            'total_follows'            => CompanyFollow::count(),
            'total_sectors'            => Sector::count(),
        ];

        $pendingCompanies = Company::where('is_approved', false)
            ->with('sector', 'owner')
            ->latest()
            ->take(5)
            ->get();

        $recentContents = Content::with('company')
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        $topCompanies = Company::approved()
            ->withCount('contents')
            ->orderByDesc('contents_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingCompanies',
            'recentContents',
            'recentUsers',
            'topCompanies'
        ));
    }
}
