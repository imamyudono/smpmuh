<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Student, Teacher, SchoolClass, Registration, Post, Attendance, Schedule, Grade, Assignment, Announcement};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    /** Admin dashboard stats */
    public function admin()
    {
        $todayAttendance = Attendance::where('date', now()->toDateString());

        return $this->success([
            'stats' => [
                'total_students' => Student::where('status', 'active')->count(),
                'total_teachers' => Teacher::count(),
                'total_classes' => SchoolClass::count(),
                'active_registrations' => Registration::whereIn('status', ['pending', 'verified'])->count(),
                'total_posts' => Post::count(),
            ],
            'recent_registrations' => Registration::latest()->limit(5)->get(['id', 'registration_number', 'student_name', 'status', 'created_at']),
            'recent_posts' => Post::latest()->limit(5)->get(['id', 'title', 'status', 'published_at']),
            'attendance_today' => [
                'present' => (clone $todayAttendance)->where('status', 'present')->count(),
                'absent' => (clone $todayAttendance)->where('status', 'absent')->count(),
                'late' => (clone $todayAttendance)->where('status', 'late')->count(),
            ],
        ]);
    }

    /** Teacher dashboard */
    public function teacher(Request $request)
    {
        $user = $request->user();
        $dayOfWeek = now()->dayOfWeekIso;

        return $this->success([
            'teacher' => $user->only('id', 'name', 'email'),
            'today_schedule' => Schedule::with(['schoolClass:id,name', 'subject:id,name,code'])
                ->where('teacher_id', $user->id)
                ->where('day_of_week', $dayOfWeek)
                ->orderBy('start_time')->get(),
            'classes_count' => Schedule::where('teacher_id', $user->id)->distinct('class_id')->count('class_id'),
            'pending_submissions' => Assignment::where('teacher_id', $user->id)
                ->withCount(['submissions' => fn($q) => $q->where('status', 'submitted')])
                ->having('submissions_count', '>', 0)->limit(5)->get(['id', 'title']),
        ]);
    }

    /** Student dashboard */
    public function student(Request $request)
    {
        $user = $request->user();
        $student = $user->student;
        if (!$student) return $this->error('Data siswa tidak ditemukan');

        $dayOfWeek = now()->dayOfWeekIso;

        return $this->success([
            'student' => ['name' => $user->name, 'class' => $student->class?->name, 'nisn' => $student->nisn],
            'today_schedule' => Schedule::with(['subject:id,name,code', 'teacher:id,name'])
                ->where('class_id', $student->class_id)
                ->where('day_of_week', $dayOfWeek)
                ->orderBy('start_time')->get(),
            'recent_grades' => Grade::where('student_id', $student->id)
                ->with('subject:id,name')->latest()->limit(5)->get(['id', 'subject_id', 'type', 'score', 'created_at']),
            'attendance_summary' => Attendance::where('student_id', $student->id)->selectRaw("
                COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
                COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
                COUNT(CASE WHEN status = 'late' THEN 1 END) as late,
                COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused,
                COUNT(CASE WHEN status = 'sick' THEN 1 END) as sick
            ")->first(),
            'upcoming_assignments' => Assignment::where('class_id', $student->class_id)
                ->where('is_published', true)->where('due_date', '>=', now())
                ->orderBy('due_date')->limit(5)->get(['id', 'title', 'due_date', 'subject_id']),
            'announcements' => Announcement::active()->forRole('student')->limit(3)->get(['id', 'title', 'content', 'type', 'priority']),
        ]);
    }

    /** Parent dashboard */
    public function parent(Request $request)
    {
        // Find students linked to this parent (by parent_email matching user email)
        $user = $request->user();
        $children = Student::where('parent_email', $user->email)->with('user:id,name')->get();

        $data = $children->map(function ($student) {
            return [
                'student' => ['name' => $student->user->name, 'class' => $student->class?->name, 'nisn' => $student->nisn],
                'recent_grades' => Grade::where('student_id', $student->id)->with('subject:id,name')->latest()->limit(5)->get(),
                'attendance_summary' => Attendance::where('student_id', $student->id)->selectRaw("
                    COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
                    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
                    COUNT(CASE WHEN status = 'late' THEN 1 END) as late
                ")->first(),
            ];
        });

        return $this->success(['children' => $data]);
    }
}
