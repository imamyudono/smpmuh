<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Registration, RegistrationDocument, AcademicYear};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    use ApiResponse;

    /** Public: PPDB info & schedule */
    public function info()
    {
        $year = AcademicYear::current();
        return $this->success([
            'academic_year' => $year?->name,
            'is_open' => $year !== null,
            'registration_count' => $year ? Registration::where('academic_year_id', $year->id)->count() : 0,
        ]);
    }

    /** Submit registration form */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'previous_school' => 'nullable|string|max:255',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_email' => 'nullable|email',
            'nisn_previous' => 'nullable|string|max:20',
        ]);

        $year = AcademicYear::current();
        if (!$year) return $this->error('Pendaftaran belum dibuka.', 400);

        $validated['academic_year_id'] = $year->id;
        $registration = Registration::create($validated);

        return $this->created([
            'registration_number' => $registration->registration_number,
            'status' => $registration->status,
            'message' => 'Pendaftaran berhasil. Silakan upload berkas.',
        ]);
    }

    /** Upload documents */
    public function uploadDocuments(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'document_type' => 'required|in:photo,birth_cert,family_card,report_card,other',
            'file' => 'required|file|max:5120', // 5MB max
        ]);

        $path = $request->file('file')->store('ppdb/documents', 'public');

        $doc = RegistrationDocument::create([
            'registration_id' => $request->registration_id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'original_name' => $request->file('file')->getClientOriginalName(),
        ]);

        return $this->created($doc, 'Berkas berhasil diupload');
    }

    /** Check registration status */
    public function status(Request $request)
    {
        $request->validate(['registration_number' => 'required|string']);

        $reg = Registration::where('registration_number', $request->registration_number)
            ->with('registrationDocuments')
            ->first();

        if (!$reg) return $this->notFound('Pendaftaran tidak ditemukan');

        return $this->success([
            'registration_number' => $reg->registration_number,
            'student_name' => $reg->student_name,
            'status' => $reg->status,
            'documents' => $reg->registrationDocuments->map(fn($d) => [
                'type' => $d->document_type,
                'is_verified' => $d->is_verified,
                'file' => $d->original_name,
            ]),
            'submitted_at' => $reg->created_at,
            'verified_at' => $reg->verified_at,
        ]);
    }

    /** Admin: list all registrations */
    public function index(Request $request)
    {
        $regs = Registration::with('registrationDocuments')
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->where('student_name', 'like', "%{$s}%"))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->paginatedResponse($regs);
    }

    /** Admin: verify registration */
    public function verify(Request $request, Registration $registration)
    {
        $request->validate(['status' => 'required|in:verified,accepted,rejected', 'notes' => 'nullable|string']);

        $registration->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return $this->success($registration->fresh(), 'Status pendaftaran diperbarui');
    }

    /** Admin: export registrations */
    public function export(Request $request)
    {
        // Placeholder - integrates with maatwebsite/excel
        $data = Registration::with('registrationDocuments')
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->get();

        return $this->success($data, 'Export data siap diunduh');
    }
}
