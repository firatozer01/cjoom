<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyApplicationController extends Controller
{
    public function create()
    {
        $sectors   = Sector::orderBy('name')->get();
        $countries = self::countriesList();
        return view('companies.apply', compact('sectors', 'countries'));
    }

    public static function countriesList(): array
    {
        return [
            'Türkiye','ABD','Almanya','Arjantin','Avustralya','Avusturya',
            'BAE','Belçika','Birleşik Krallık','Brezilya','Bulgaristan',
            'Çek Cumhuriyeti','Çin','Danimarka','Endonezya','Finlandiya',
            'Fransa','Güney Afrika','Güney Kore','Hindistan','Hollanda',
            'İspanya','İsrail','İsveç','İsviçre','İtalya','Japonya',
            'Kanada','Kazakistan','Macaristan','Meksika','Mısır',
            'Norveç','Pakistan','Polonya','Portekiz','Romanya','Rusya',
            'Singapur','Suudi Arabistan','Şili','Tayland','Ukrayna',
            'Yeni Zelanda','Yunanistan','Diğer',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:191',
            'sector_id'     => 'nullable|exists:sectors,id',
            'city'          => 'nullable|string|max:191',
            'country'       => 'nullable|string|max:191',
            'founded_year'  => 'nullable|integer|min:1800|max:' . date('Y'),
            'website_url'   => 'nullable|url|max:191',
            'phone'         => 'nullable|string|max:50',
            'employee_count'=> 'nullable|string|max:50',
            'brands'        => 'nullable|string|max:1000',
            'description'   => 'nullable|string|max:2000',
            'contact_name'  => 'nullable|string|max:191',
            'contact_title' => 'nullable|string|max:191',
            'contact_phone' => 'nullable|string|max:50',
        ]);

        $slug = Str::slug($data['name']);
        $original = $slug;
        $i = 1;
        while (Company::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        Company::create(array_merge($data, [
            'user_id'     => auth()->id(),
            'slug'        => $slug,
            'is_approved' => false,
            'is_verified' => false,
        ]));

        return redirect()->route('home')->with('success', 'Şirket başvurunuz alındı! Admin onayından sonra yayınlanacaktır.');
    }
}
