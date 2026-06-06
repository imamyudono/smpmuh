<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Semester;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index(Request $request)
    {
        $query = ReportCard::with(['student.class', 'semester.academicYear', 'schoolClass']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        $reportCards = $query->latest('generated_at')->paginate(20);
        $classes = SchoolClass::orderBy('name')->get();
        $semesters = Semester::with('academicYear')->latest('start_date')->get();

        return view('dashboard.report-cards.index', compact('reportCards', 'classes', 'semesters'));
    }

    public function create()
    {
        $students = Student::with('class')->get()->sortBy('class.name');
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        $classes = SchoolClass::orderBy('name')->get();
        return view('dashboard.report-cards.form', compact('students', 'semesters', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester_id' => 'required|exists:semesters,id',
            'class_id' => 'required|exists:classes,id',
            'total_score' => 'nullable|numeric',
            'rank' => 'nullable|integer',
            'status' => 'required|in:draft,published',
            'teacher_notes' => 'nullable|string',
            'principal_notes' => 'nullable|string',
        ]);

        if (ReportCard::where('student_id', $request->student_id)->where('semester_id', $request->semester_id)->exists()) {
            return back()->withInput()->with('error', 'Rapor untuk siswa dan semester ini sudah ada.');
        }

        ReportCard::create(array_merge($request->only(['student_id', 'semester_id', 'class_id', 'total_score', 'rank', 'status', 'teacher_notes', 'principal_notes']), [
            'generated_at' => $request->status === 'published' ? now() : null,
        ]));

        return redirect()->route('dashboard.report-cards.index')->with('success', 'Rapor berhasil ditambahkan.');
    }

    public function edit(ReportCard $reportCard)
    {
        $students = Student::with('class')->get()->sortBy('class.name');
        $semesters = Semester::with('academicYear')->orderByDesc('start_date')->get();
        $classes = SchoolClass::orderBy('name')->get();
        return view('dashboard.report-cards.form', compact('reportCard', 'students', 'semesters', 'classes'));
    }

    public function update(Request $request, ReportCard $reportCard)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester_id' => 'required|exists:semesters,id',
            'class_id' => 'required|exists:classes,id',
            'total_score' => 'nullable|numeric',
            'rank' => 'nullable|integer',
            'status' => 'required|in:draft,published',
            'teacher_notes' => 'nullable|string',
            'principal_notes' => 'nullable|string',
        ]);

        if (ReportCard::where('student_id', $request->student_id)->where('semester_id', $request->semester_id)->where('id', '!=', $reportCard->id)->exists()) {
            return back()->withInput()->with('error', 'Rapor untuk siswa dan semester ini sudah ada.');
        }

        $reportCard->update(array_merge($request->only(['student_id', 'semester_id', 'class_id', 'total_score', 'rank', 'status', 'teacher_notes', 'principal_notes']), [
            'generated_at' => ($request->status === 'published' && !$reportCard->generated_at) ? now() : $reportCard->generated_at,
        ]));

        return redirect()->route('dashboard.report-cards.index')->with('success', 'Rapor berhasil diperbarui.');
    }

    public function destroy(ReportCard $reportCard)
    {
        $reportCard->delete();
        return redirect()->route('dashboard.report-cards.index')->with('success', 'Rapor berhasil dihapus.');
    }
}
