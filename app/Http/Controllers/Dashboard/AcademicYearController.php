<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::withCount(['semesters', 'classes'])->orderByDesc('start_date')->paginate(10);
        return view('dashboard.academic.years.index', compact('years'));
    }

    public function create()
    {
        return view('dashboard.academic.years.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($request->boolean('is_active')) {
            AcademicYear::where('is_active', true)->update(['is_active' => false]);
        }

        $year = AcademicYear::create([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Auto-create semesters
        $midDate = $year->start_date->copy()->addMonths(6);
        Semester::create([
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
            'start_date' => $year->start_date,
            'end_date' => $midDate->copy()->subDay(),
            'is_active' => $request->boolean('is_active'),
        ]);
        Semester::create([
            'academic_year_id' => $year->id,
            'name' => 'Genap',
            'start_date' => $midDate,
            'end_date' => $year->end_date,
            'is_active' => false,
        ]);

        return redirect()->route('dashboard.academic.years.index')->with('success', 'Tahun ajaran berhasil dibuat beserta 2 semester.');
    }

    public function edit(AcademicYear $year)
    {
        $year->load('semesters');
        return view('dashboard.academic.years.form', compact('year'));
    }

    public function update(Request $request, AcademicYear $year)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($request->boolean('is_active') && !$year->is_active) {
            AcademicYear::where('is_active', true)->update(['is_active' => false]);
            Semester::where('is_active', true)->update(['is_active' => false]);
        }

        $year->update([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('dashboard.academic.years.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(AcademicYear $year)
    {
        $year->delete();
        return redirect()->route('dashboard.academic.years.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
