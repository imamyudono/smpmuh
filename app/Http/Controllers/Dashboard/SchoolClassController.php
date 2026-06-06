<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $query = SchoolClass::with(['academicYear', 'homeroomTeacher'])
            ->withCount('students')
            ->orderBy('grade_level')
            ->orderBy('name');

        if (auth()->user()->hasRole('guru')) {
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->push(SchoolClass::where('homeroom_teacher_id', auth()->id())->first()?->id)
                ->filter()
                ->unique()
                ->toArray();
            
            $query->whereIn('id', $teacherClassIds);
        }

        $classes = $query->paginate(15);
        return view('dashboard.academic.classes.index', compact('classes'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $years = AcademicYear::orderByDesc('start_date')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        return view('dashboard.academic.classes.form', compact('years', 'teachers'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|in:VII,VIII,IX',
            'academic_year_id' => 'required|exists:academic_years,id',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'capacity' => 'required|integer|min:1|max:50',
        ]);

        SchoolClass::create($request->only(['name', 'grade_level', 'academic_year_id', 'homeroom_teacher_id', 'capacity']));

        return redirect()->route('dashboard.academic.classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $class)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $years = AcademicYear::orderByDesc('start_date')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        return view('dashboard.academic.classes.form', compact('class', 'years', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|in:VII,VIII,IX',
            'academic_year_id' => 'required|exists:academic_years,id',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'capacity' => 'required|integer|min:1|max:50',
        ]);

        $class->update($request->only(['name', 'grade_level', 'academic_year_id', 'homeroom_teacher_id', 'capacity']));

        return redirect()->route('dashboard.academic.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $class)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $class->delete();
        return redirect()->route('dashboard.academic.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
