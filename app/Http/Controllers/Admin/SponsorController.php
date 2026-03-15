<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SponsorController extends Controller
{
    public function index()
    {
        $sponsors = Sponsor::orderBy('sort_order')->get();
        return view('admin.sponsors.index', compact('sponsors'));
    }

    public function create()
    {
        return view('admin.sponsors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'url'        => 'nullable|url|max:255',
            'logo'       => 'nullable|image|max:2048',
            'is_active'  => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('sponsors', 'public');
        }
        unset($data['logo']);
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Sponsor::create($data);
        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor eklendi.');
    }

    public function edit(Sponsor $sponsor)
    {
        return view('admin.sponsors.edit', compact('sponsor'));
    }

    public function update(Request $request, Sponsor $sponsor)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'url'        => 'nullable|url|max:255',
            'logo'       => 'nullable|image|max:2048',
            'is_active'  => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('logo')) {
            if ($sponsor->logo_path) Storage::disk('public')->delete($sponsor->logo_path);
            $data['logo_path'] = $request->file('logo')->store('sponsors', 'public');
        }
        unset($data['logo']);
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? $sponsor->sort_order;

        $sponsor->update($data);
        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor güncellendi.');
    }

    public function destroy(Sponsor $sponsor)
    {
        if ($sponsor->logo_path) Storage::disk('public')->delete($sponsor->logo_path);
        $sponsor->delete();
        return back()->with('success', 'Sponsor silindi.');
    }
}
