<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Content::announcements()->with('company')->orderByDesc('published_at');

        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('title_en', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('description_en', 'like', "%{$q}%")
                    ->orWhereHas('company', fn($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        $announcements = $query->paginate(15)->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    public function show(Content $content)
    {
        abort_unless($content->type === 'announcement', 404);
        $content->load('company.sector');

        $related = Content::announcements()
            ->with('company')
            ->where('company_id', $content->company_id)
            ->where('id', '!=', $content->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $moreAnnouncements = Content::announcements()
            ->with('company')
            ->where('id', '!=', $content->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('announcements.show', compact('content', 'related', 'moreAnnouncements'));
    }
}
