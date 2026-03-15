<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Content;
use App\Models\Sector;
use App\Http\Controllers\CompanyApplicationController;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $company = Company::where('user_id', auth()->id())->with('sector', 'contents')->first();

        // Takip edilen şirketlerin son içerikleri
        $followedFeed = Content::whereHas('company', function ($q) {
                $q->whereIn('id', auth()->user()->follows()->pluck('companies.id'));
            })
            ->with('company')
            ->orderByDesc('published_at')
            ->take(10)
            ->get();

        return view('dashboard.index', compact('company', 'followedFeed'));
    }

    public function editCompany()
    {
        $company   = Company::where('user_id', auth()->id())->firstOrFail();
        $sectors   = Sector::orderBy('name')->get();
        $countries = CompanyApplicationController::countriesList();
        return view('dashboard.edit-company', compact('company', 'sectors', 'countries'));
    }

    public function updateCompany(Request $request)
    {
        $company = Company::where('user_id', auth()->id())->firstOrFail();

        $data = $request->validate([
            'name'                => 'required|string|max:191',
            'sector_id'           => 'nullable|exists:sectors,id',
            'city'                => 'nullable|string|max:191',
            'country'             => 'nullable|string|max:191',
            'founded_year'        => 'nullable|integer|min:1800|max:' . date('Y'),
            'website_url'         => 'nullable|url|max:191',
            'main_video_url'      => 'nullable|url|max:191',
            'description'         => 'nullable|string|max:5000',
            'description_en'      => 'nullable|string|max:5000',
            'phone'               => 'nullable|string|max:50',
            'employee_count'      => 'nullable|string|max:50',
            'brands'              => 'nullable|string|max:1000',
            'brands_en'           => 'nullable|string|max:1000',
            'contact_name'        => 'nullable|string|max:191',
            'contact_title'       => 'nullable|string|max:191',
            'contact_phone'       => 'nullable|string|max:50',
            'linkedin_url'        => 'nullable|url|max:191',
            'twitter_url'         => 'nullable|url|max:191',
            'instagram_url'       => 'nullable|url|max:191',
            'facebook_url'        => 'nullable|url|max:191',
            'youtube_channel_url' => 'nullable|url|max:191',
            'logo'                => 'nullable|image|max:2048',
            'cover_image'         => 'nullable|image|max:5120',
        ]);

        if ($data['name'] !== $company->name) {
            $slug = Str::slug($data['name']);
            $original = $slug;
            $i = 1;
            while (Company::where('slug', $slug)->where('id', '!=', $company->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        $company->update($data);

        return redirect()->route('dashboard')->with('success', 'Şirket profili güncellendi.');
    }

    public function createContent()
    {
        $company = Company::where('user_id', auth()->id())->where('is_approved', true)->firstOrFail();
        return view('dashboard.add-content', compact('company'));
    }

    public function storeContent(Request $request)
    {
        $company = Company::where('user_id', auth()->id())->where('is_approved', true)->firstOrFail();

        $data = $request->validate([
            'type'           => 'required|in:video,interview,launch,culture,announcement',
            'title'          => 'required|string|max:191',
            'title_en'       => 'nullable|string|max:191',
            'description'    => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url'      => 'nullable|url|max:191',
            'thumbnail_url'  => 'nullable|url|max:191',
            'published_at'   => 'nullable|date',
        ]);

        $data['company_id']   = $company->id;
        $data['published_at'] = $data['published_at'] ?? now();

        $content = Content::create($data);

        // Takipçilere bildirim gönder
        $content->setRelation('company', $company);
        foreach ($company->followers as $follower) {
            $follower->notify(new NewAnnouncementNotification($content));
        }

        return redirect()->route('dashboard')->with('success', 'İçerik başarıyla eklendi.');
    }

    public function destroyContent(Content $content)
    {
        $company = Company::where('user_id', auth()->id())->firstOrFail();
        abort_unless($content->company_id === $company->id, 403);

        $content->delete();
        return redirect()->route('dashboard')->with('success', 'İçerik silindi.');
    }
}
