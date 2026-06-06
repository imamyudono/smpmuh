<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderBy('date', 'desc')->paginate(10);
        return view('dashboard.cms.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('dashboard.cms.achievements.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|string',
            'category' => 'required|string',
            'date' => 'required|date',
            'participants' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('achievements', 'public');
        }

        // Convert participants string to array if needed
        $participants = $request->participants ? explode(',', $request->participants) : [];
        $participants = array_map('trim', $participants);

        Achievement::create([
            'title' => $request->title,
            'description' => $request->description,
            'level' => $request->level,
            'category' => $request->category,
            'date' => $request->date,
            'participants' => $participants,
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard.cms.achievements.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement)
    {
        return view('dashboard.cms.achievements.form', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|string',
            'category' => 'required|string',
            'date' => 'required|date',
            'participants' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($achievement->image) {
                Storage::disk('public')->delete($achievement->image);
            }
            $achievement->image = $request->file('image')->store('achievements', 'public');
        }

        $participants = $request->participants ? explode(',', $request->participants) : [];
        $participants = array_map('trim', $participants);

        $achievement->update([
            'title' => $request->title,
            'description' => $request->description,
            'level' => $request->level,
            'category' => $request->category,
            'date' => $request->date,
            'participants' => $participants,
        ]);

        return redirect()->route('dashboard.cms.achievements.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement)
    {
        if ($achievement->image) {
            Storage::disk('public')->delete($achievement->image);
        }
        $achievement->delete();

        return redirect()->route('dashboard.cms.achievements.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}
