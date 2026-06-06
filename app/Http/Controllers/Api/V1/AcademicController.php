<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{AcademicYear, Semester, SchoolClass, Subject, Schedule, Grade, Attendance, ReportCard, Student};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    use ApiResponse;

    // ─── Academic Years ───
    public function academicYears() { return $this->success(AcademicYear::with('semesters')->latest()->get()); }

    public function storeAcademicYear(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date',
        ]);
        return $this->created(AcademicYear::create($data));
    }

    public function updateAcademicYear(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate(['name' => 'string', 'start_date' => 'date', 'end_date' => 'date']);
        $academicYear->update($data);
        return $this->success($academicYear);
    }

    public function activateAcademicYear(AcademicYear $academicYear)
    {
        AcademicYear::where('is_active', true)->update(['is_active' => false]);
        $academicYear->update(['is_active' => true]);
        return $this->success($academicYear, 'Tahun ajaran diaktifkan');
    }

    // ─── Semesters ───
    public function storeSemester(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required|in:Ganjil,Genap',
            'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date',
        ]);
        return $this->created(Semester::create($data));
    }

    // ─── Classes ───
    public function classes(Request $request)
    {
        $classes = SchoolClass::with(['homeroomTeacher:id,name', 'academicYear:id,name'])
            ->withCount('students')
            ->when($request->grade_level, fn($q, $g) => $q->where('grade_level', $g))
            ->get();
        return $this->success($classes);
    }

    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'grade_level' => 'required|in:VII,VIII,IX',
            'academic_year_id' => 'required|exists:academic_years,id',
            'homeroom_teacher_id' => 'nullable|exists:users,id', 'capacity' => 'integer|min:1',
        ]);
        return $this->created(SchoolClass::create($data));
    }

    public function updateClass(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'name' => 'string', 'grade_level' => 'in:VII,VIII,IX',
            'homeroom_teacher_id' => 'nullable|exists:users,id', 'capacity' => 'integer',
        ]);
        $class->update($data);
        return $this->success($class);
    }

    public function classStudents(SchoolClass $class)
    {
        return $this->success($class->students()->with('user:id,name,email')->get());
    }

    // ─── Subjects ───
    public function subjects() { return $this->success(Subject::with('teacher:id,name')->get()); }

    public function storeSubject(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'code' => 'required|string|unique:subjects',
            'grade_level' => 'in:VII,VIII,IX,all', 'teacher_id' => 'nullable|exists:users,id',
            'credits' => 'integer|min:1', 'description' => 'nullable|string',
        ]);
        return $this->created(Subject::create($data));
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => 'string', 'code' => 'string|unique:subjects,code,' . $subject->id,
            'grade_level' => 'in:VII,VIII,IX,all', 'teacher_id' => 'nullable|exists:users,id',
        ]);
        $subject->update($data);
        return $this->success($subject);
    }

    // ─── Schedules ───
    public function schedules(Request $request)
    {
        $schedules = Schedule::with(['schoolClass:id,name', 'subject:id,name,code', 'teacher:id,name'])
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->teacher_id, fn($q, $id) => $q->where('teacher_id', $id))
            ->when($request->day, fn($q, $d) => $q->where('day_of_week', $d))
            ->orderBy('day_of_week')->orderBy('start_time')
            ->get();
        return $this->success($schedules);
    }

    public function todaySchedule(Request $request)
    {
        $dayOfWeek = now()->dayOfWeekIso; // 1=Mon..7=Sun
        $user = $request->user();

        $query = Schedule::with(['schoolClass:id,name', 'subject:id,name,code', 'teacher:id,name'])
            ->where('day_of_week', $dayOfWeek);

        if ($user->isStudent()) {
            $query->where('class_id', $user->student?->class_id);
        } elseif ($user->isTeacher()) {
            $query->where('teacher_id', $user->id);
        }

        return $this->success($query->orderBy('start_time')->get());
    }

    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'class_id' => 'required|exists:classes,id', 'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id', 'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i', 'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string', 'semester_id' => 'required|exists:semesters,id',
        ]);
        return $this->created(Schedule::create($data));
    }

    public function updateSchedule(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'class_id' => 'exists:classes,id', 'subject_id' => 'exists:subjects,id',
            'teacher_id' => 'exists:users,id', 'day_of_week' => 'integer|between:1,7',
            'start_time' => 'date_format:H:i', 'end_time' => 'date_format:H:i',
            'room' => 'nullable|string',
        ]);
        $schedule->update($data);
        return $this->success($schedule);
    }

    public function destroySchedule(Schedule $schedule)
    {
        $schedule->delete();
        return $this->success(null, 'Jadwal dihapus');
    }

    // ─── Grades ───
    public function grades(Request $request)
    {
        $grades = Grade::with(['student.user:id,name', 'subject:id,name,code', 'semester:id,name'])
            ->when($request->student_id, fn($q, $id) => $q->where('student_id', $id))
            ->when($request->subject_id, fn($q, $id) => $q->where('subject_id', $id))
            ->when($request->semester_id, fn($q, $id) => $q->where('semester_id', $id))
            ->when($request->type, fn($q, $t) => $q->where('type', $t))
            ->paginate($request->per_page ?? 20);

        return $this->paginatedResponse($grades);
    }

    public function storeGrade(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id', 'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id', 'type' => 'required|in:daily,midterm,final,assignment',
            'score' => 'required|numeric|min:0|max:100', 'notes' => 'nullable|string',
        ]);
        $data['graded_by'] = $request->user()->id;
        $data['graded_at'] = now();

        return $this->created(Grade::create($data));
    }

    public function batchGrades(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id', 'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:daily,midterm,final,assignment',
            'grades' => 'required|array|min:1',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0|max:100',
            'grades.*.notes' => 'nullable|string',
        ]);

        $inserted = 0;
        foreach ($request->grades as $item) {
            Grade::updateOrCreate(
                ['student_id' => $item['student_id'], 'subject_id' => $request->subject_id, 'semester_id' => $request->semester_id, 'type' => $request->type],
                ['score' => $item['score'], 'notes' => $item['notes'] ?? null, 'graded_by' => $request->user()->id, 'graded_at' => now()]
            );
            $inserted++;
        }

        return $this->success(['processed' => $inserted], 'Nilai berhasil disimpan');
    }

    public function gradeRecap(Student $student)
    {
        $grades = Grade::where('student_id', $student->id)
            ->with(['subject:id,name,code', 'semester:id,name'])
            ->get()
            ->groupBy('semester.name');

        return $this->success(['student' => $student->load('user:id,name'), 'grades' => $grades]);
    }

    // ─── Attendances ───
    public function attendances(Request $request)
    {
        $attendances = Attendance::with(['student.user:id,name', 'schoolClass:id,name'])
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->date, fn($q, $d) => $q->where('date', $d))
            ->when($request->student_id, fn($q, $id) => $q->where('student_id', $id))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest('date')
            ->paginate($request->per_page ?? 30);

        return $this->paginatedResponse($attendances);
    }

    public function storeAttendance(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id', 'class_id' => 'required|exists:classes,id',
            'date' => 'required|date', 'status' => 'required|in:present,absent,late,excused,sick',
            'notes' => 'nullable|string',
        ]);
        $data['method'] = 'manual';
        $data['recorded_by'] = $request->user()->id;

        $attendance = Attendance::updateOrCreate(
            ['student_id' => $data['student_id'], 'date' => $data['date']],
            $data
        );

        return $this->created($attendance);
    }

    public function batchAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id', 'date' => 'required|date',
            'attendances' => 'required|array|min:1',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:present,absent,late,excused,sick',
            'attendances.*.notes' => 'nullable|string',
        ]);

        foreach ($request->attendances as $item) {
            Attendance::updateOrCreate(
                ['student_id' => $item['student_id'], 'date' => $request->date],
                ['class_id' => $request->class_id, 'status' => $item['status'], 'notes' => $item['notes'] ?? null, 'method' => 'manual', 'recorded_by' => $request->user()->id]
            );
        }

        return $this->success(['processed' => count($request->attendances)], 'Presensi berhasil disimpan');
    }

    public function qrCheckIn(Request $request)
    {
        $user = $request->user();
        if (!$user->isStudent()) return $this->forbidden('Hanya siswa yang bisa check-in');

        $student = $user->student;
        if (!$student || !$student->class_id) return $this->error('Data siswa tidak lengkap');

        $attendance = Attendance::updateOrCreate(
            ['student_id' => $student->id, 'date' => now()->toDateString()],
            ['class_id' => $student->class_id, 'status' => 'present', 'check_in_time' => now()->toTimeString(), 'method' => 'qr']
        );

        return $this->success($attendance, 'Check-in berhasil');
    }

    public function myAttendance(Request $request)
    {
        $student = $request->user()->student;
        if (!$student) return $this->error('Bukan siswa');

        $attendances = Attendance::where('student_id', $student->id)->latest('date')->paginate(30);
        return $this->paginatedResponse($attendances);
    }

    public function attendanceSummary(Student $student)
    {
        $summary = Attendance::where('student_id', $student->id)->selectRaw("
            COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
            COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
            COUNT(CASE WHEN status = 'late' THEN 1 END) as late,
            COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused,
            COUNT(CASE WHEN status = 'sick' THEN 1 END) as sick,
            COUNT(*) as total
        ")->first();

        return $this->success(['student' => $student->load('user:id,name'), 'summary' => $summary]);
    }

    // ─── Report Cards ───
    public function reportCards(Request $request)
    {
        $cards = ReportCard::with(['student.user:id,name', 'semester:id,name', 'schoolClass:id,name'])
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->semester_id, fn($q, $id) => $q->where('semester_id', $id))
            ->paginate($request->per_page ?? 15);

        return $this->paginatedResponse($cards);
    }

    public function generateReportCards(Request $request)
    {
        $request->validate(['class_id' => 'required|exists:classes,id', 'semester_id' => 'required|exists:semesters,id']);

        $students = Student::where('class_id', $request->class_id)->get();
        $generated = 0;

        foreach ($students as $student) {
            $totalScore = Grade::where('student_id', $student->id)->where('semester_id', $request->semester_id)->avg('score');

            ReportCard::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $request->semester_id],
                ['class_id' => $request->class_id, 'total_score' => round($totalScore ?? 0, 2), 'status' => 'draft', 'generated_at' => now()]
            );
            $generated++;
        }

        return $this->success(['generated' => $generated], 'Rapor berhasil digenerate');
    }

    public function showReportCard(ReportCard $reportCard)
    {
        $reportCard->load(['student.user:id,name', 'semester.academicYear', 'schoolClass']);

        $grades = Grade::where('student_id', $reportCard->student_id)
            ->where('semester_id', $reportCard->semester_id)
            ->with('subject:id,name,code')
            ->get()
            ->groupBy('subject.name');

        return $this->success(['report_card' => $reportCard, 'grades' => $grades]);
    }

    public function reportCardPdf(ReportCard $reportCard)
    {
        // Placeholder: integrate with barryvdh/laravel-dompdf
        $reportCard->load(['student.user', 'semester.academicYear', 'schoolClass']);
        return $this->success($reportCard, 'PDF generation placeholder');
    }
}
