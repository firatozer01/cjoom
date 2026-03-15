<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Sector;
use App\Http\Controllers\CompanyApplicationController;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::approved()->with('sector');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('sektor')) {
            $query->whereHas('sector', fn($q) => $q->where('slug', $request->sektor));
        }

        if ($request->filled('sehir')) {
            $query->where('city', 'like', '%' . $request->sehir . '%');
        }

        if ($request->filled('ulke')) {
            $query->where('country', 'like', '%' . $request->ulke . '%');
        }

        if ($request->filled('yil_min')) {
            $query->where('founded_year', '>=', (int) $request->yil_min);
        }

        if ($request->filled('yil_max')) {
            $query->where('founded_year', '<=', (int) $request->yil_max);
        }

        if ($request->boolean('dogrulandi')) {
            $query->where('is_verified', true);
        }

        $companies = $query->latest()->paginate(12)->withQueryString();
        $sectors   = Sector::all();
        $countries = CompanyApplicationController::countriesList();

        return view('companies.index', compact('companies', 'sectors', 'countries'));
    }

    public function show(Company $company)
    {
        abort_unless($company->is_approved, 404);

        $contents      = $company->contents()->with('company')->paginate(10);
        $videos        = $company->videos()->get();
        $announcements = $company->announcements()->take(5)->get();

        return view('companies.show', compact('company', 'contents', 'videos', 'announcements'));
    }
}
