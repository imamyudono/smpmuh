<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Semester;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['student.user', 'student.class', 'subject', 'semester.academicYear', 'grader']);

        // Base Data for Filters
        $semesters = Semester::with('academicYear')->latest('start_date')->get();
        $isGuru = auth()->user()->hasRole('guru');
        $homeroomClass = $isGuru ? SchoolClass::where('homeroom_teacher_id', auth()->id())->first() : null;
        $teacherSchedules = $isGuru ? \App\Models\Schedule::where('teacher_id', auth()->id())->get() : collect();

        if ($isGuru) {
            $teacherClassIds = $teacherSchedules->pluck('class_id')->push($homeroomClass?->id)->filter()->unique()->toArray();
            $classes = SchoolClass::whereIn('id', $teacherClassIds)->orderBy('name')->get();

            // Filter Subjects based on selected Class
            $selectedClassId = $request->class_id;
            if ($selectedClassId) {
                $isWaliKelasForSelected = $homeroomClass && $homeroomClass->id == $selectedClassId;
                if ($isWaliKelasForSelected) {
                    $subjects = Subject::where('is_active', true)->orderBy('name')->get();
                } else {
                    $mySubjectIdsInThisClass = $teacherSchedules->where('class_id', $selectedClassId)->pluck('subject_id')->unique()->toArray();
                    $subjects = Subject::whereIn('id', $mySubjectIdsInThisClass)->where('is_active', true)->orderBy('name')->get();
                }
            } else {
                // If no class selected, show all my subjects + all subjects if I'm a Wali Kelas anywhere (for dropdown variety)
                $mySubjectIds = $teacherSchedules->pluck('subject_id')->unique()->toArray();
                if ($homeroomClass) {
                    $subjects = Subject::where('is_active', true)->orderBy('name')->get();
                } else {
                    $subjects = Subject::whereIn('id', $mySubjectIds)->where('is_active', true)->orderBy('name')->get();
                }
            }
        } else {
            $classes = SchoolClass::orderBy('name')->get();
            $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        }

        // --- Handle Bulk Logic ---
        $isBulk = $request->filled('class_id') && $request->filled('subject_id') && $request->filled('semester_id');
        
        // Authorization check for Bulk Mode
        if ($isBulk && $isGuru) {
            $isTaughtByMe = $teacherSchedules->where('class_id', $request->class_id)->where('subject_id', $request->subject_id)->count() > 0;
            $isMyHomeroom = $homeroomClass && $homeroomClass->id == $request->class_id;
            
            if (!$isTaughtByMe && !$isMyHomeroom) {
                $isBulk = false; // Block bulk mode if not authorized
            }
        }

        $students = collect();
        $existingGrades = [];
        $weights = null;
        $attendanceScores = [];

        if ($isBulk) {
            $students = Student::with('user')->where('class_id', $request->class_id)
                ->get()->sortBy('user.name');
            
            // --- Calculation Prep ---
            $weights = \App\Models\GradeWeight::where('teacher_id', auth()->id())
                ->where('subject_id', $request->subject_id)
                ->first() ?: new \App\Models\GradeWeight([
                    'weight_attendance' => 20,
                    'weight_daily' => 20,
                    'weight_assignment' => 20,
                    'weight_uts' => 20,
                    'weight_uas' => 20,
                ]);

            $semester = Semester::find($request->semester_id);
            
            // Calculate Attendance Score (0-100) per student
            $attendanceData = \App\Models\Attendance::where('class_id', $request->class_id)
                ->where('subject_id', $request->subject_id)
                ->whereBetween('date', [$semester->start_date, $semester->end_date])
                ->select('student_id', \Illuminate\Support\Facades\DB::raw('count(*) as total_sessions'), \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count"))
                ->groupBy('student_id')
                ->get()
                ->keyBy('student_id');

            $attendanceScores = [];
            foreach ($students as $st) {
                $stat = $attendanceData->get($st->id);
                $attendanceScores[$st->id] = ($stat && $stat->total_sessions > 0) 
                    ? ($stat->present_count / $stat->total_sessions) * 100 
                    : 100; // Default to 100 if no sessions? Or 0? Let's say 100 as grace or follow school policy.
            }

            $rawGrades = Grade::where('subject_id', $request->subject_id)
                ->where('semester_id', $request->semester_id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get();

            foreach ($rawGrades as $g) {
                $type = $g->type;
                if ($type == 'midterm') $type = 'uts';
                if ($type == 'final') $type = 'uas';
                $existingGrades[$g->student_id][$type] = $g->score;
            }
        }

        // Default list query logic (if not bulk or just for background)
        if ($request->filled('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        if ($isGuru) {
            $query->where(function($q) use ($homeroomClass, $teacherSchedules) {
                if ($homeroomClass) {
                    $q->orWhereHas('student', function($sq) use ($homeroomClass) {
                        $sq->where('class_id', $homeroomClass->id);
                    });
                }
                foreach($teacherSchedules as $schedule) {
                    $q->orWhere(function($subq) use ($schedule) {
                        $subq->where('subject_id', $schedule->subject_id)
                             ->whereHas('student', function($sq) use ($schedule) {
                                  $sq->where('class_id', $schedule->class_id);
                             });
                    });
                }
            });
        }

        $grades = $query->latest()->paginate(20);

        return view('dashboard.grades.index', compact(
            'grades', 'classes', 'subjects', 'semesters', 'isBulk', 'students', 'existingGrades', 'weights', 'attendanceScores'
        ));
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'grades' => 'required|array',
            'grades.*.*' => 'nullable|numeric|min:0|max:100',
        ]);

        // Authorization check for Guru
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $isTaughtByMe = \App\Models\Schedule::where('teacher_id', auth()->id())
                ->where('class_id', $request->class_id)
                ->where('subject_id', $request->subject_id)
                ->exists();

            $isMyHomeroom = $homeroomClass && $homeroomClass->id == $request->class_id;

            abort_unless($isTaughtByMe || $isMyHomeroom, 403, 'Akses ditolak.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            foreach ($request->grades as $studentId => $scores) {
                foreach ($scores as $type => $score) {
                    $dbType = $type;
                    if ($type == 'uts') $dbType = 'midterm';
                    if ($type == 'uas') $dbType = 'final';

                    if ($score === null || $score === '') {
                        Grade::where('student_id', $studentId)
                            ->where('subject_id', $request->subject_id)
                            ->where('semester_id', $request->semester_id)
                            ->where('type', $dbType)
                            ->delete();
                        continue;
                    }

                    Grade::updateOrCreate(
                        [
                            'student_id' => $studentId,
                            'subject_id' => $request->subject_id,
                            'semester_id' => $request->semester_id,
                            'type' => $dbType,
                        ],
                        [
                            'score' => $score,
                            'graded_by' => auth()->id(),
                            'graded_at' => now(),
                        ]
                    );
                }
            }
        });

        return redirect()->back()->with('success', 'Data nilai berhasil diperbarui secara massal.');
    }

    public function create(Request $request)
    {
        $subjectId = $request->input('subject_id');
        $classId = $request->input('class_id');
        
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();

            $teacherClassIds = $teacherSchedules->pluck('class_id')->push($homeroomClass?->id)->filter()->unique()->toArray();
            
            $students = Student::with('class')->whereIn('class_id', $teacherClassIds)->get()->sortBy('class.name');
            $subjects = Subject::where('is_active', true)->orderBy('name')->get(); 
        } else {
            $students = Student::with('class')->get()->sortBy('class.name');
            $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        }
        
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        return view('dashboard.grades.form', compact('students', 'subjects', 'semesters', 'classId', 'subjectId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:daily,midterm,final,assignment',
            'score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        Grade::create(array_merge($request->only(['student_id', 'subject_id', 'semester_id', 'type', 'score', 'notes']), [
            'graded_by' => auth()->id(),
            'graded_at' => now(),
        ]));

        return redirect()->route('dashboard.grades.index')->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function edit(Grade $grade)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();

            $teacherClassIds = $teacherSchedules->pluck('class_id')->push($homeroomClass?->id)->filter()->unique()->toArray();
            
            // Check if teacher is authorized to edit this grade
            $isAuthorized = ($homeroomClass && $grade->student->class_id == $homeroomClass->id) || 
                            $teacherSchedules->where('class_id', $grade->student->class_id)->where('subject_id', $grade->subject_id)->count() > 0;
            
            abort_unless($isAuthorized, 403, 'Akses ditolak.');

            $students = Student::with('class')->whereIn('class_id', $teacherClassIds)->get()->sortBy('class.name');
            $subjects = Subject::where('is_active', true)->orderBy('name')->get(); 
        } else {
            $students = Student::with('class')->get()->sortBy('class.name');
            $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        }

        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        return view('dashboard.grades.form', compact('grade', 'students', 'subjects', 'semesters'));
    }

    public function update(Request $request, Grade $grade)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();

            $isAuthorized = ($homeroomClass && $grade->student->class_id == $homeroomClass->id) || 
                            $teacherSchedules->where('class_id', $grade->student->class_id)->where('subject_id', $grade->subject_id)->count() > 0;
            
            abort_unless($isAuthorized, 403, 'Akses ditolak.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:daily,midterm,final,assignment',
            'score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $grade->update(array_merge($request->only(['student_id', 'subject_id', 'semester_id', 'type', 'score', 'notes']), [
            'graded_by' => auth()->id(),
            'graded_at' => now(),
        ]));

        return redirect()->route('dashboard.grades.index')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Grade $grade)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();

            $isAuthorized = ($homeroomClass && $grade->student->class_id == $homeroomClass->id) || 
                            $teacherSchedules->where('class_id', $grade->student->class_id)->where('subject_id', $grade->subject_id)->count() > 0;
            
            abort_unless($isAuthorized, 403, 'Akses ditolak.');
        }

        $grade->delete();
        return redirect()->route('dashboard.grades.index')->with('success', 'Nilai berhasil dihapus.');
    }
}
