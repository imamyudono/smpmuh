<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['schoolClass', 'subject', 'teacher', 'semester.academicYear']);

        if (auth()->user()->hasRole('guru')) {
            $query->where('teacher_id', auth()->id());

            $teacherClassIds = Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->filter()
                ->unique()
                ->toArray();
            
            $classes = SchoolClass::whereIn('id', $teacherClassIds)->orderBy('name')->get();
        } else {
            $classes = SchoolClass::orderBy('name')->get();
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->paginate(20);
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();

        return view('dashboard.academic.schedules.index', compact('schedules', 'classes', 'semesters'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        return view('dashboard.academic.schedules.form', compact('classes', 'subjects', 'teachers', 'semesters'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:100',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        Schedule::create($request->only(['class_id', 'subject_id', 'teacher_id', 'day_of_week', 'start_time', 'end_time', 'room', 'semester_id']));

        return redirect()->route('dashboard.academic.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        return view('dashboard.academic.schedules.form', compact('schedule', 'classes', 'subjects', 'teachers', 'semesters'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:100',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $schedule->update($request->only(['class_id', 'subject_id', 'teacher_id', 'day_of_week', 'start_time', 'end_time', 'room', 'semester_id']));

        return redirect()->route('dashboard.academic.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $schedule->delete();
        return redirect()->route('dashboard.academic.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
