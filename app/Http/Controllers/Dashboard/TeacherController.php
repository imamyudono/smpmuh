<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $query = Teacher::with('user');

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                  ->orWhere('nuptk', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by active status
        if ($request->has('is_active') && $request->input('is_active') !== '') {
            $query->where('is_active', $request->input('is_active'));
        }

        $teachers = $query->latest()->paginate(15)->withQueryString();

        return view('dashboard.cms.teachers.index', compact('teachers'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $teacher = new Teacher();
        return view('dashboard.cms.teachers.form', compact('teacher'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nip' => 'nullable|string|unique:teachers,nip',
            'nuptk' => 'nullable|string|unique:teachers,nuptk',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'religion' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'education_level' => 'required|in:S1,S2,S3',
            'subject_specialty' => 'nullable|string|max:255',
            'status' => 'required|in:PNS,honorer,kontrak',
            'join_date' => 'nullable|date',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Create user account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'teacher',
                'email_verified_at' => now(),
            ]);

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('teachers', 'public');
            }

            // Create teacher record
            Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nuptk' => $validated['nuptk'],
                'gender' => $validated['gender'],
                'birth_place' => $validated['birth_place'],
                'birth_date' => $validated['birth_date'],
                'religion' => $validated['religion'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'education_level' => $validated['education_level'],
                'subject_specialty' => $validated['subject_specialty'],
                'status' => $validated['status'],
                'join_date' => $validated['join_date'],
                'is_active' => $request->has('is_active'),
                'photo' => $photoPath,
            ]);
        });

        return redirect()->route('dashboard.cms.teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Teacher $teacher)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $teacher->load(['user', 'subjects', 'schedules', 'homeroomClass']);
        return view('dashboard.cms.teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $teacher->load('user');
        return view('dashboard.cms.teachers.form', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'password' => 'nullable|string|min:6',
            'nip' => 'nullable|string|unique:teachers,nip,' . $teacher->id,
            'nuptk' => 'nullable|string|unique:teachers,nuptk,' . $teacher->id,
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'religion' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'education_level' => 'required|in:S1,S2,S3',
            'subject_specialty' => 'nullable|string|max:255',
            'status' => 'required|in:PNS,honorer,kontrak',
            'join_date' => 'nullable|date',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($validated, $request, $teacher) {
            // Update user account
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $teacher->user->update($userData);

            // Handle photo upload
            if ($request->hasFile('photo')) {
                if ($teacher->photo) {
                    Storage::disk('public')->delete($teacher->photo);
                }
                $validated['photo'] = $request->file('photo')->store('teachers', 'public');
            } else {
                unset($validated['photo']);
            }

            // Remove user-only fields
            unset($validated['name'], $validated['email'], $validated['password']);
            $validated['is_active'] = $request->has('is_active');

            $teacher->update($validated);
        });

        return redirect()->route('dashboard.cms.teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }
        $teacher->user->delete();

        return redirect()->route('dashboard.cms.teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
