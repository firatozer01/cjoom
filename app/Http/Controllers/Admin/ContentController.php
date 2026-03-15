<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::with('company')->orderByDesc('published_at')->paginate(20);
        return view('admin.contents.index', compact('contents'));
    }

    public function create()
    {
        $companies = Company::approved()->orderBy('name')->get();
        return view('admin.contents.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id'    => 'required|exists:companies,id',
            'type'          => 'required|in:video,announcement,interview,launch,culture',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'video_url'     => 'nullable|url',
            'thumbnail_url' => 'nullable|url',
            'published_at'  => 'nullable|date',
        ]);

        $data['published_at'] = $data['published_at'] ?? now();
        // culture tipi validation'da yok, ekleyelim
        if (!in_array($data['type'], ['video','announcement','interview','launch','culture'])) {
            $data['type'] = 'video';
        }

        Content::create($data);

        return redirect()->route('admin.contents.index')->with('success', 'İçerik oluşturuldu.');
    }

    public function destroy(Content $content)
    {
        $content->delete();
        return back()->with('success', 'İçerik silindi.');
    }
}
