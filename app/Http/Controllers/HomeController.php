<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Content;
use App\Models\Setting;
use App\Models\Sponsor;

class HomeController extends Controller
{
    public function index()
    {
        $latestCompanies     = Company::approved()->with('sector')->latest()->take(4)->get();
        $latestVideos        = Content::videos()->with('company')->orderByDesc('published_at')->take(3)->get();
        $latestAnnouncements = Content::announcements()->with('company')->orderByDesc('published_at')->take(2)->get();
        $sponsors            = Sponsor::active()->get();
        $heroBgType      = Setting::get('hero_bg_type', 'none');
        $heroBgValue     = Setting::get('hero_bg_value', '');

        $locale = app()->getLocale();

        if ($locale === 'en') {
            $heroTitle1      = Setting::get('hero_title_1_en', 'Discover Companies');
            $heroTitle2      = Setting::get('hero_title_2_en', 'Through Official Videos');
            $heroDescription = Setting::get('hero_description_en', 'Corporate videos, CEO interviews and the latest announcements. No comments, no likes — just pure business from the brands themselves.');
        } else {
            $heroTitle1      = Setting::get('hero_title_1', 'Şirketleri Resmi Videolarıyla');
            $heroTitle2      = Setting::get('hero_title_2', 'Hemen Keşfedin');
            $heroDescription = Setting::get('hero_description', 'Kurumsal tanıtım videoları, CEO röportajları ve en son duyurular. Yorum yok, beğeni yok, sadece markaların kendi sesinden saf iş dünyası.');
        }

        return view('home.index', compact('latestCompanies', 'latestVideos', 'latestAnnouncements', 'sponsors', 'heroBgType', 'heroBgValue', 'heroTitle1', 'heroTitle2', 'heroDescription'));
    }
}
