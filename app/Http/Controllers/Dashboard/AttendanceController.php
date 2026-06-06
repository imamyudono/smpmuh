<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::query()
            ->leftJoin('classes', 'attendances.class_id', '=', 'classes.id')
            ->leftJoin('subjects', 'attendances.subject_id', '=', 'subjects.id')
            ->select(
                'attendances.date',
                'attendances.class_id',
                'attendances.subject_id',
                'classes.name as class_name',
                'subjects.name as subject_name',
                \Illuminate\Support\Facades\DB::raw('count(*) as total_students'),
                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN attendances.status IN ('present', 'late') THEN 1 ELSE 0 END) as count_present"),
                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN attendances.status IN ('absent', 'excused', 'sick') THEN 1 ELSE 0 END) as count_not_present")
            )
            ->groupBy('attendances.date', 'attendances.class_id', 'attendances.subject_id', 'classes.name', 'subjects.name');

        $user = auth()->user();
        $isGuru = $user->hasRole('guru');
        
        if ($isGuru) {
            $teacher = $user->teacher;
            $homeroomClassId = SchoolClass::where('homeroom_teacher_id', $user->id)->first()?->id;
            
            // Get all classes where this teacher has a schedule
            $scheduledClassIds = \App\Models\Schedule::where('teacher_id', $user->id)->pluck('class_id')->toArray();
            
            // Allow Wali Kelas to see ALL attendance records for their homeroom class
            $teacherClassIds = array_unique(array_filter(array_merge($scheduledClassIds, [$homeroomClassId])));
            
            $query->whereIn('attendances.class_id', $teacherClassIds);
            $classes = SchoolClass::whereIn('id', $teacherClassIds)->orderBy('name')->get();
        } else {
            $classes = SchoolClass::orderBy('name')->get();
        }

        if ($request->filled('date')) {
            $query->whereDate('attendances.date', $request->date);
        }
        if ($request->filled('class_id')) {
            $query->where('attendances.class_id', $request->class_id);
        }

        $rekap = $query->orderByDesc('attendances.date')
            ->orderBy('classes.name')
            ->paginate(15);
        
        return view('dashboard.attendance.index', compact('rekap', 'classes'));
    }

    public function create(Request $request)
    {
        $schedule = null;
        $students = collect();
        $isBulk = false;

        // Get classes and subjects taught by this teacher for filtering
        if (auth()->user()->hasRole('guru')) {
            $isWaliKelasAnywhere = SchoolClass::where('homeroom_teacher_id', auth()->id())->exists();
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();
            $myClassIds = $teacherSchedules->pluck('class_id')->push(SchoolClass::where('homeroom_teacher_id', auth()->id())->pluck('id'))->flatten()->unique()->toArray();
            
            $classes = SchoolClass::whereIn('id', $isWaliKelasAnywhere ? SchoolClass::all()->pluck('id') : $myClassIds)->orderBy('name')->get(); // Temporarily let them choose any class if they are a Wali or restricted? Actually keep consistent.
            
            // Re-evaluating class scope for Guru
            $classes = SchoolClass::whereIn('id', $myClassIds)->orderBy('name')->get();

            $selectedClassId = $request->class_id;
            if ($selectedClassId) {
                $taughtSubjectIds = $teacherSchedules->where('class_id', $selectedClassId)->pluck('subject_id')->unique()->toArray();
                $subjects = \App\Models\Subject::whereIn('id', $taughtSubjectIds)->orderBy('name')->get();
            } else {
                $mySubjectIds = $teacherSchedules->pluck('subject_id')->unique()->toArray();
                $subjects = \App\Models\Subject::whereIn('id', $mySubjectIds)->orderBy('name')->get();
            }
        } else {
            $classes = SchoolClass::orderBy('name')->get();
            $subjects = \App\Models\Subject::orderBy('name')->get();
        }

        // Handle Filter
        $existingAttendances = [];
        if ($request->filled('class_id') && $request->filled('subject_id')) {
            $isBulk = true;
            $isWaliKelas = SchoolClass::where('id', $request->class_id)->where('homeroom_teacher_id', auth()->id())->exists();
            
            $schedule = \App\Models\Schedule::where('class_id', $request->class_id)
                ->where('subject_id', $request->subject_id)
                ->when(auth()->user()->hasRole('guru') && !$isWaliKelas, function($q) {
                    $q->where('teacher_id', auth()->id());
                })
                ->first();

            $students = Student::with('user')->where('class_id', $request->class_id)
                ->get()->sortBy('user.name');

            // Fetch existing attendance data for state preservation
            $date = $request->date ?? today()->toDateString();
            $rawAttendances = Attendance::where('class_id', $request->class_id)
                ->where('date', $date)
                ->where('subject_id', $request->subject_id)
                ->get();
            
            foreach ($rawAttendances as $att) {
                $existingAttendances[$att->student_id] = $att->status;
            }
        }

        return view('dashboard.attendance.form', compact('students', 'classes', 'subjects', 'isBulk', 'schedule', 'existingAttendances'));
    }

    public function store(Request $request)
    {
        if ($request->has('is_bulk')) {
            // Bulk Save
            $request->validate([
                'schedule_id' => 'nullable|exists:schedules,id',
                'subject_id' => 'required|exists:subjects,id',
                'class_id' => 'required|exists:classes,id',
                'date' => 'required|date',
                'attendances' => 'required|array',
                'attendances.*.status' => 'required|in:present,absent,late,excused,sick',
                'attendances.*.notes' => 'nullable|string',
            ]);

            $scheduleId = $request->schedule_id;
            $subjectId = $request->subject_id;
            $classId = $request->class_id;
            
            // Authorization for guru: Only allow saving if they teach this subject in this class
            if (auth()->user()->hasRole('guru')) {
                $hasSchedule = \App\Models\Schedule::where('teacher_id', auth()->id())
                    ->where('class_id', $classId)
                    ->where('subject_id', $subjectId)
                    ->exists();
                
                abort_unless($hasSchedule, 403, 'Anda hanya dapat mengisi presensi untuk mata pelajaran yang Anda ajar.');
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($request, $scheduleId, $subjectId, $classId) {
                foreach ($request->attendances as $studentId => $data) {
                    Attendance::updateOrCreate(
                        [
                            'student_id' => $studentId, 
                            'date' => $request->date,
                            'subject_id' => $subjectId,
                        ],
                        [
                            'class_id' => $classId,
                            'schedule_id' => $scheduleId,
                            'status' => $data['status'],
                            'notes' => $data['notes'] ?? null,
                            'recorded_by' => auth()->id(),
                        ]
                    );
                }
            });

            $className = SchoolClass::find($classId)?->name ?? 'Kelas';
            $displayDate = \Carbon\Carbon::parse($request->date)->translatedFormat('d F Y');
            return redirect()->route('dashboard.attendance.index')->with('success', "Berhasil menyimpan presensi {$className} untuk tanggal {$displayDate}.");
        }

        // Legacy Single Save
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused,sick',
            'check_in_time' => 'nullable',
            'method' => 'required|in:manual,qr,geofence',
            'notes' => 'nullable|string',
        ]);

        if (auth()->user()->hasRole('guru')) {
            $homeroomClassId = SchoolClass::where('homeroom_teacher_id', auth()->id())->first()?->id;
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->push($homeroomClassId)
                ->filter()->unique()->toArray();
            
            abort_unless(in_array($request->class_id, $teacherClassIds), 403, 'Akses ditolak.');
        }

        // check uniqueness manually with proper error message (ignoring schedule_id for legacy)
        if (Attendance::where('student_id', $request->student_id)->where('date', $request->date)->whereNull('schedule_id')->exists()) {
            return back()->withInput()->with('error', 'Presensi untuk siswa ini pada tanggal tersebut sudah ada.');
        }

        Attendance::create(array_merge($request->only(['student_id', 'class_id', 'date', 'status', 'check_in_time', 'method', 'notes']), [
            'recorded_by' => auth()->id(),
        ]));

        return redirect()->route('dashboard.attendance.index')->with('success', 'Presensi berhasil ditambahkan.');
    }

    public function edit(Attendance $attendance)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClassId = SchoolClass::where('homeroom_teacher_id', auth()->id())->first()?->id;
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->push($homeroomClassId)
                ->filter()->unique()->toArray();
            
            abort_unless(in_array($attendance->class_id, $teacherClassIds), 403, 'Akses ditolak.');

            $classes = SchoolClass::whereIn('id', $teacherClassIds)->orderBy('name')->get();
            $students = Student::with('class')->whereIn('class_id', $teacherClassIds)->get()->sortBy('class.name');
        } else {
            $students = Student::with('class')->get()->sortBy('class.name');
            $classes = SchoolClass::orderBy('name')->get();
        }
        return view('dashboard.attendance.form', compact('attendance', 'students', 'classes'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused,sick',
            'check_in_time' => 'nullable',
            'method' => 'required|in:manual,qr,geofence',
            'notes' => 'nullable|string',
        ]);

        if (auth()->user()->hasRole('guru')) {
            $homeroomClassId = SchoolClass::where('homeroom_teacher_id', auth()->id())->first()?->id;
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->push($homeroomClassId)
                ->filter()->unique()->toArray();
            
            abort_unless(in_array($request->class_id, $teacherClassIds), 403, 'Akses ditolak.');
            abort_unless(in_array($attendance->class_id, $teacherClassIds), 403, 'Akses ditolak.');
        }

        if (Attendance::where('student_id', $request->student_id)->where('date', $request->date)->where('id', '!=', $attendance->id)->exists()) {
            return back()->withInput()->with('error', 'Presensi untuk siswa ini pada tanggal tersebut sudah ada.');
        }

        $attendance->update(array_merge($request->only(['student_id', 'class_id', 'date', 'status', 'check_in_time', 'method', 'notes']), [
            'recorded_by' => auth()->id(),
        ]));

        return redirect()->route('dashboard.attendance.index')->with('success', 'Presensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClassId = SchoolClass::where('homeroom_teacher_id', auth()->id())->first()?->id;
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id')
                ->push($homeroomClassId)
                ->filter()->unique()->toArray();
            
            abort_unless(in_array($attendance->class_id, $teacherClassIds), 403, 'Akses ditolak.');
        }

        $attendance->delete();
        return redirect()->route('dashboard.attendance.index')->with('success', 'Presensi berhasil dihapus.');
    }
}
