<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectorController extends Controller
{
    public function index()
    {
        $sectors = Sector::withCount('companies')->orderBy('name')->get();
        return view('admin.sectors.index', compact('sectors'));
    }

    public function create()
    {
        return view('admin.sectors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191|unique:sectors,name',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $original = $data['slug'];
        $i = 1;
        while (Sector::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $original . '-' . $i++;
        }

        Sector::create($data);

        return redirect()->route('admin.sectors.index')->with('success', 'Sektör oluşturuldu.');
    }

    public function edit(Sector $sector)
    {
        return view('admin.sectors.edit', compact('sector'));
    }

    public function update(Request $request, Sector $sector)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191|unique:sectors,name,' . $sector->id,
        ]);

        $data['slug'] = Str::slug($data['name']);
        $original = $data['slug'];
        $i = 1;
        while (Sector::where('slug', $data['slug'])->where('id', '!=', $sector->id)->exists()) {
            $data['slug'] = $original . '-' . $i++;
        }

        $sector->update($data);

        return redirect()->route('admin.sectors.index')->with('success', 'Sektör güncellendi.');
    }

    public function destroy(Sector $sector)
    {
        $sector->delete();
        return back()->with('success', 'Sektör silindi.');
    }
}
