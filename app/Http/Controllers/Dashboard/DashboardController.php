<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Agenda;
use App\Models\SchoolClass;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Cek jika user adalah siswa
        if ($user->hasRole('siswa') && $user->student) {
            $student = $user->student()->with(['class.homeroomTeacher'])->first();

            // Agenda terdekat (global)
            $upcomingAgendas = Agenda::where('start_date', '>=', now())
                ->orderBy('start_date')
                ->take(3)
                ->get();

            // Jadwal hari ini
            $todaySchedules = \App\Models\Schedule::with(['subject', 'teacher'])
                ->where('class_id', $student->class_id)
                ->where('day_of_week', now()->dayOfWeekIso)
                ->orderBy('start_time')
                ->get();

            // Nilai (Grades) di-group per Mapel
            $grades = \App\Models\Grade::with('subject')
                ->where('student_id', $student->id)
                ->latest()
                ->get()
                ->groupBy(function($grade) {
                    return $grade->subject?->name ?? 'Umum';
                });

            // Rekap Presensi Bulan Ini
            $attendances = \App\Models\Attendance::where('student_id', $student->id)
                ->whereMonth('date', now()->month)
                ->get();
            
            $attendanceStats = [
                'hadir' => $attendances->whereIn('status', ['present', 'late'])->count(),
                'izin' => $attendances->where('status', 'excused')->count(),
                'sakit' => $attendances->where('status', 'sick')->count(),
                'alpa' => $attendances->where('status', 'absent')->count(),
                'total' => $attendances->count(),
                'percentage' => $attendances->count() > 0 ? round(($attendances->whereIn('status', ['present', 'late'])->count() / $attendances->count()) * 100) : 100,
            ];

            return view('dashboard.student', compact('student', 'upcomingAgendas', 'todaySchedules', 'grades', 'attendanceStats'));
        }

        // Cek jika user adalah guru
        if ($user->hasRole('guru')) {
            $currentSemester = \App\Models\Semester::current();

            // Jadwal Hari Ini
            $todaySchedules = \App\Models\Schedule::with(['subject', 'schoolClass'])
                ->where('teacher_id', $user->id)
                ->where('day_of_week', now()->dayOfWeekIso)
                ->orderBy('start_time')
                ->get();
                
            // Attendance Today Stats
            $attendanceStats = \App\Models\Attendance::whereIn('schedule_id', $todaySchedules->pluck('id'))
                ->where('date', now()->format('Y-m-d'))
                ->select(\Illuminate\Support\Facades\DB::raw("count(*) as total"), \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present"))
                ->first();
                
            // Agenda terdekat (global)
            $upcomingAgendas = Agenda::where('start_date', '>=', now())
                ->orderBy('start_date')
                ->take(3)
                ->get();
                
            // Wali Kelas (Homeroom)
            $homeroomClass = \App\Models\SchoolClass::withCount('students')
                ->with(['students.user'])
                ->where('homeroom_teacher_id', $user->id)
                ->first();
                
            $gradingProgress = 0;
            $averageGrade = 0;
            if ($homeroomClass && $homeroomClass->students_count > 0 && $currentSemester) {
                $studentIds = $homeroomClass->students->pluck('id');
                $studentsWithGrades = \App\Models\Grade::whereIn('student_id', $studentIds)
                    ->where('semester_id', $currentSemester->id)
                    ->distinct('student_id')
                    ->count();
                $gradingProgress = round(($studentsWithGrades / $homeroomClass->students_count) * 100);
                
                $averageGrade = \App\Models\Grade::whereIn('student_id', $studentIds)
                    ->where('semester_id', $currentSemester->id)
                    ->avg('score') ?? 0;
            }
                
            // Total Kelas Ajar
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', $user->id)->pluck('class_id');
            if ($homeroomClass) {
                $teacherClassIds->push($homeroomClass->id);
            }
            $allowedClassIds = $teacherClassIds->filter()->unique()->toArray();
            
            $teacherClasses = \App\Models\SchoolClass::whereIn('id', $allowedClassIds)
                ->withCount('students')
                ->with('academicYear')
                ->orderBy('name')
                ->get();
                
            $totalClassesTaught = $teacherClasses->count();

            return view('dashboard.teacher', compact(
                'todaySchedules', 'upcomingAgendas', 'homeroomClass', 
                'totalClassesTaught', 'teacherClasses', 'attendanceStats', 
                'gradingProgress', 'averageGrade'
            ));
        }

        // Statistik real dari database untuk admin
        $stats = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'classes' => SchoolClass::count(),
            'achievements' => Achievement::count(),
            'facilities' => Facility::count(),
            'posts' => Post::count(),
        ];

        // Agenda terdekat (upcoming)
        $upcomingAgendas = Agenda::where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        // Berita terbaru
        $latestPosts = Post::with('category')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard.index', compact('stats', 'upcomingAgendas', 'latestPosts'));
    }
}
