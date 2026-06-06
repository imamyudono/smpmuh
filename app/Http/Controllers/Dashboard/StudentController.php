<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['user', 'class']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by class (for everyone)
        if ($classId = $request->input('class_id')) {
            $query->where('class_id', $classId);
        }

        // Privacy Filter for Guru
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id');
            if ($homeroomClass) {
                $teacherClassIds->push($homeroomClass->id);
            }
            $allowedClassIds = $teacherClassIds->filter()->unique()->toArray();
            
            $query->whereIn('class_id', $allowedClassIds);
            
            // Limit classes dropdown
            $classes = SchoolClass::whereIn('id', $allowedClassIds)->orderBy('name')->get();
        } else {
            $classes = SchoolClass::orderBy('name')->get();
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by gender
        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        $students = $query->latest()->paginate(15)->withQueryString();

        return view('dashboard.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $student = new Student();
        $classes = SchoolClass::orderBy('name')->get();
        return view('dashboard.students.form', compact('student', 'classes'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nisn' => 'required|string|unique:students,nisn',
            'nis' => 'required|string|unique:students,nis',
            'class_id' => 'nullable|exists:classes,id',
            'entry_year' => 'required|digits:4',
            'status' => 'required|in:active,graduated,transfer,dropout',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'blood_type' => 'nullable|string|max:5',
            'photo' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Create user account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'email_verified_at' => now(),
            ]);

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('students', 'public');
            }

            // Create student record
            Student::create([
                'user_id' => $user->id,
                'nisn' => $validated['nisn'],
                'nis' => $validated['nis'],
                'class_id' => $validated['class_id'],
                'entry_year' => $validated['entry_year'],
                'status' => $validated['status'],
                'gender' => $validated['gender'],
                'birth_date' => $validated['birth_date'],
                'birth_place' => $validated['birth_place'],
                'religion' => $validated['religion'],
                'address' => $validated['address'],
                'parent_name' => $validated['parent_name'],
                'parent_phone' => $validated['parent_phone'],
                'parent_email' => $validated['parent_email'],
                'blood_type' => $validated['blood_type'],
                'photo' => $photoPath,
            ]);
        });

        return redirect()->route('dashboard.students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        if (auth()->user()->hasRole('guru')) {
            $homeroomClass = SchoolClass::where('homeroom_teacher_id', auth()->id())->first();
            $teacherClassIds = \App\Models\Schedule::where('teacher_id', auth()->id())->pluck('class_id');
            if ($homeroomClass) {
                $teacherClassIds->push($homeroomClass->id);
            }
            $allowedClassIds = $teacherClassIds->filter()->unique()->toArray();
            abort_unless(in_array($student->class_id, $allowedClassIds), 403, 'Akses ditolak.');
        }

        $student->load(['user', 'class', 'grades', 'attendances']);
        return view('dashboard.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $student->load('user');
        $classes = SchoolClass::orderBy('name')->get();
        return view('dashboard.students.form', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'password' => 'nullable|string|min:6',
            'nisn' => 'required|string|unique:students,nisn,' . $student->id,
            'nis' => 'required|string|unique:students,nis,' . $student->id,
            'class_id' => 'nullable|exists:classes,id',
            'entry_year' => 'required|digits:4',
            'status' => 'required|in:active,graduated,transfer,dropout',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'blood_type' => 'nullable|string|max:5',
            'photo' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($validated, $request, $student) {
            // Update user account
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $student->user->update($userData);

            // Handle photo upload
            if ($request->hasFile('photo')) {
                if ($student->photo) {
                    Storage::disk('public')->delete($student->photo);
                }
                $validated['photo'] = $request->file('photo')->store('students', 'public');
            } else {
                unset($validated['photo']);
            }

            // Remove user-only fields
            unset($validated['name'], $validated['email'], $validated['password']);

            $student->update($validated);
        });

        return redirect()->route('dashboard.students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        // This will cascade delete the student record via the user relationship
        $student->user->delete();

        return redirect()->route('dashboard.students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
