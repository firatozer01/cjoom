<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Content;
use App\Models\Sector;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Content::videos()->with('company.sector')->orderByDesc('published_at');

        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('title_en', 'like', "%{$q}%")
                    ->orWhereHas('company', fn($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($sector = $request->input('sektor')) {
            $query->whereHas('company.sector', fn($s) => $s->where('slug', $sector));
        }

        if ($company = $request->input('sirket')) {
            $query->where('company_id', $company);
        }

        $videos    = $query->paginate(12)->withQueryString();
        $sectors   = Sector::orderBy('name')->get();
        $companies = Company::approved()->orderBy('name')->get(['id', 'name']);

        return view('videos.index', compact('videos', 'sectors', 'companies'));
    }

    public function show(Content $content)
    {
        abort_unless($content->isVideo(), 404);
        $content->load('company.sector');

        $related = Content::videos()
            ->with('company')
            ->where('company_id', $content->company_id)
            ->where('id', '!=', $content->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $moreSameType = Content::videos()
            ->with('company')
            ->where('type', $content->type)
            ->where('id', '!=', $content->id)
            ->where('company_id', '!=', $content->company_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('videos.show', compact('content', 'related', 'moreSameType'));
    }
}
