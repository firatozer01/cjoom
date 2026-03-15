<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CompanyApplicationController;
use App\Models\Company;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('sector')->latest()->paginate(20);
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        $sectors   = Sector::all();
        $countries = CompanyApplicationController::countriesList();
        return view('admin.companies.create', compact('sectors', 'countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'sector_id'      => 'nullable|exists:sectors,id',
            'country'        => 'nullable|string|max:100',
            'city'           => 'nullable|string|max:100',
            'founded_year'   => 'nullable|integer|min:1800|max:' . date('Y'),
            'description'    => 'nullable|string',
            'website_url'    => 'nullable|url',
            'phone'          => 'nullable|string|max:50',
            'employee_count' => 'nullable|string|max:50',
            'brands'         => 'nullable|string|max:1000',
            'main_video_url' => 'nullable|url',
            'contact_name'   => 'nullable|string|max:191',
            'contact_title'  => 'nullable|string|max:191',
            'contact_phone'  => 'nullable|string|max:50',
            'logo'                => 'nullable|image|max:2048',
            'cover_image'         => 'nullable|image|max:5120',
            'linkedin_url'        => 'nullable|url|max:191',
            'twitter_url'         => 'nullable|url|max:191',
            'instagram_url'       => 'nullable|url|max:191',
            'facebook_url'        => 'nullable|url|max:191',
            'youtube_channel_url' => 'nullable|url|max:191',
        ]);

        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        Company::create($data);

        return redirect()->route('admin.companies.index')->with('success', 'Şirket oluşturuldu.');
    }

    public function edit(Company $company)
    {
        $sectors   = Sector::all();
        $countries = CompanyApplicationController::countriesList();
        return view('admin.companies.edit', compact('company', 'sectors', 'countries'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'sector_id'      => 'nullable|exists:sectors,id',
            'country'        => 'nullable|string|max:100',
            'city'           => 'nullable|string|max:100',
            'founded_year'   => 'nullable|integer|min:1800|max:' . date('Y'),
            'description'    => 'nullable|string',
            'website_url'    => 'nullable|url',
            'phone'          => 'nullable|string|max:50',
            'employee_count' => 'nullable|string|max:50',
            'brands'         => 'nullable|string|max:1000',
            'main_video_url' => 'nullable|url',
            'contact_name'   => 'nullable|string|max:191',
            'contact_title'  => 'nullable|string|max:191',
            'contact_phone'  => 'nullable|string|max:50',
            'logo'                => 'nullable|image|max:2048',
            'cover_image'         => 'nullable|image|max:5120',
            'linkedin_url'        => 'nullable|url|max:191',
            'twitter_url'         => 'nullable|url|max:191',
            'instagram_url'       => 'nullable|url|max:191',
            'facebook_url'        => 'nullable|url|max:191',
            'youtube_channel_url' => 'nullable|url|max:191',
            'is_verified'         => 'boolean',
            'is_approved'         => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        $company->update($data);

        return redirect()->route('admin.companies.index')->with('success', 'Şirket güncellendi.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('admin.companies.index')->with('success', 'Şirket silindi.');
    }

    public function approve(Company $company)
    {
        $company->update(['is_approved' => true]);
        return back()->with('success', $company->name . ' onaylandı.');
    }
}
