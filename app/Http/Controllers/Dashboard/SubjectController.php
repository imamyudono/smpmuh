<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $query = Subject::with('teacher')->orderBy('grade_level')->orderBy('name');

        if (auth()->user()->hasRole('guru')) {
            $query->where('teacher_id', auth()->id());
        }

        $subjects = $query->paginate(15);
        return view('dashboard.academic.subjects.index', compact('subjects'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Anda tidak memiliki akses untuk menambah data ini.');
        
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        return view('dashboard.academic.subjects.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Anda tidak memiliki akses untuk menambah data ini.');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code',
            'grade_level' => 'required|in:VII,VIII,IX,all',
            'teacher_id' => 'nullable|exists:users,id',
            'credits' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Subject::create([
            'name' => $request->name,
            'code' => $request->code,
            'grade_level' => $request->grade_level,
            'teacher_id' => $request->teacher_id,
            'credits' => $request->credits,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('dashboard.academic.subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Subject $subject)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Anda tidak memiliki akses untuk mengubah data ini.');
        
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        return view('dashboard.academic.subjects.form', compact('subject', 'teachers'));
    }

    public function update(Request $request, Subject $subject)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Anda tidak memiliki akses untuk mengubah data ini.');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'grade_level' => 'required|in:VII,VIII,IX,all',
            'teacher_id' => 'nullable|exists:users,id',
            'credits' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $subject->update([
            'name' => $request->name,
            'code' => $request->code,
            'grade_level' => $request->grade_level,
            'teacher_id' => $request->teacher_id,
            'credits' => $request->credits,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('dashboard.academic.subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Anda tidak memiliki akses untuk menghapus data ini.');
        
        $subject->delete();
        return redirect()->route('dashboard.academic.subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
