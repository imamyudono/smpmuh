<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::with('advisor.user')->paginate(10);
        return view('dashboard.cms.extracurriculars.index', compact('extracurriculars'));
    }

    public function create()
    {
        $teachers = Teacher::with('user')->get();
        return view('dashboard.cms.extracurriculars.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'schedule' => 'nullable|string',
            'advisor_id' => 'nullable|exists:users,id',
            'max_members' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('extracurriculars', 'public');
        }

        Extracurricular::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $imagePath,
            'schedule' => $request->schedule,
            'advisor_id' => $request->advisor_id,
            'max_members' => $request->max_members,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('dashboard.cms.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $extracurricular)
    {
        $teachers = Teacher::with('user')->get();
        return view('dashboard.cms.extracurriculars.form', compact('extracurricular', 'teachers'));
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'schedule' => 'nullable|string',
            'advisor_id' => 'nullable|exists:users,id',
            'max_members' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($extracurricular->image) {
                Storage::disk('public')->delete($extracurricular->image);
            }
            $extracurricular->image = $request->file('image')->store('extracurriculars', 'public');
        }

        $extracurricular->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'schedule' => $request->schedule,
            'advisor_id' => $request->advisor_id,
            'max_members' => $request->max_members,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('dashboard.cms.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        if ($extracurricular->image) {
            Storage::disk('public')->delete($extracurricular->image);
        }
        $extracurricular->delete();

        return redirect()->route('dashboard.cms.extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
