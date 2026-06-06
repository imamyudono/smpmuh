<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Material, Assignment, AssignmentSubmission};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ElearningController extends Controller
{
    use ApiResponse;

    // ─── Materials ───
    public function materials(Request $request)
    {
        $materials = Material::with(['subject:id,name', 'schoolClass:id,name', 'teacher:id,name'])
            ->when($request->subject_id, fn($q, $id) => $q->where('subject_id', $id))
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->user()->isStudent(), fn($q) => $q->published())
            ->orderBy('sort_order')
            ->paginate($request->per_page ?? 15);

        return $this->paginatedResponse($materials);
    }

    public function storeMaterial(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id', 'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255', 'description' => 'nullable|string',
            'type' => 'required|in:document,video,link',
            'file' => 'required_if:type,document|file|max:10240',
            'external_url' => 'required_if:type,link,video|nullable|url',
            'is_published' => 'boolean',
        ]);

        $data['teacher_id'] = $request->user()->id;

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('materials', 'public');
        }

        if ($request->is_published) {
            $data['published_at'] = now();
        }

        return $this->created(Material::create($data));
    }

    public function updateMaterial(Request $request, Material $material)
    {
        $data = $request->validate([
            'title' => 'string|max:255', 'description' => 'nullable|string',
            'is_published' => 'boolean', 'sort_order' => 'integer',
        ]);

        if (isset($data['is_published']) && $data['is_published'] && !$material->published_at) {
            $data['published_at'] = now();
        }

        $material->update($data);
        return $this->success($material);
    }

    public function destroyMaterial(Material $material)
    {
        $material->delete();
        return $this->success(null, 'Materi dihapus');
    }

    // ─── Assignments ───
    public function assignments(Request $request)
    {
        $assignments = Assignment::with(['subject:id,name', 'schoolClass:id,name', 'teacher:id,name'])
            ->withCount('submissions')
            ->when($request->subject_id, fn($q, $id) => $q->where('subject_id', $id))
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->user()->isStudent(), fn($q) => $q->where('is_published', true))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->paginatedResponse($assignments);
    }

    public function storeAssignment(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id', 'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255', 'description' => 'nullable|string',
            'due_date' => 'required|date|after:now', 'max_score' => 'numeric|min:1',
            'allow_late' => 'boolean', 'is_published' => 'boolean',
        ]);
        $data['teacher_id'] = $request->user()->id;

        return $this->created(Assignment::create($data));
    }

    public function showAssignment(Assignment $assignment)
    {
        $assignment->load(['subject', 'schoolClass', 'teacher:id,name', 'submissions.student.user:id,name']);
        return $this->success($assignment);
    }

    public function updateAssignment(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'title' => 'string', 'description' => 'nullable|string',
            'due_date' => 'date', 'max_score' => 'numeric', 'allow_late' => 'boolean', 'is_published' => 'boolean',
        ]);
        $assignment->update($data);
        return $this->success($assignment);
    }

    /** Student submits assignment */
    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $user = $request->user();
        if (!$user->isStudent()) return $this->forbidden();

        $student = $user->student;
        if (!$assignment->allow_late && now()->gt($assignment->due_date)) {
            return $this->error('Batas waktu pengumpulan telah lewat', 422);
        }

        $data = $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        $submission = AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            array_merge($data, ['submitted_at' => now(), 'status' => 'submitted'])
        );

        return $this->created($submission, 'Tugas berhasil dikumpulkan');
    }

    /** Teacher grades submission */
    public function gradeSubmission(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        $data = $request->validate([
            'score' => 'required|numeric|min:0|max:' . $assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $data['score'],
            'feedback' => $data['feedback'] ?? null,
            'graded_at' => now(),
            'graded_by' => $request->user()->id,
            'status' => 'graded',
        ]);

        return $this->success($submission, 'Nilai tugas disimpan');
    }
}
