<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::paginate(10);
        return view('dashboard.cms.facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('dashboard.cms.facilities.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:lab,library,sport,class,other',
            'capacity' => 'nullable|integer',
            'condition' => 'required|in:good,fair,poor',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('facilities', 'public');
        }

        Facility::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'category' => $request->category,
            'capacity' => $request->capacity,
            'condition' => $request->condition,
            'images' => $imagePath ? [$imagePath] : null,
        ]);

        return redirect()->route('dashboard.cms.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('dashboard.cms.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:lab,library,sport,class,other',
            'capacity' => 'nullable|integer',
            'condition' => 'required|in:good,fair,poor',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'category' => $request->category,
            'capacity' => $request->capacity,
            'condition' => $request->condition,
        ];

        if ($request->hasFile('image')) {
            // Delete old images if exist
            if ($facility->images && is_array($facility->images)) {
                foreach ($facility->images as $old) {
                    Storage::disk('public')->delete($old);
                }
            }
            $data['images'] = [$request->file('image')->store('facilities', 'public')];
        }

        $facility->update($data);

        return redirect()->route('dashboard.cms.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->images && is_array($facility->images)) {
            foreach ($facility->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }
        $facility->delete();

        return redirect()->route('dashboard.cms.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
