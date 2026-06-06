<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{User, Teacher, Student, Staff, Inventory, Alumni, Download, Facility, Extracurricular, Achievement, Setting};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    use ApiResponse;

    // ─── User Management ───
    public function users(Request $request)
    {
        $users = User::when($request->role, fn($q, $r) => $q->where('role', $r))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->latest()->paginate($request->per_page ?? 15);
        return $this->paginatedResponse($users);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8', 'role' => 'required|in:admin,teacher,homeroom,student,parent,alumni',
            'phone' => 'nullable|string',
        ]);
        $data['password'] = Hash::make($data['password']);
        return $this->created(User::create($data));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'string|max:255', 'email' => 'email|unique:users,email,' . $user->id,
            'role' => 'in:admin,teacher,homeroom,student,parent,alumni',
            'phone' => 'nullable|string', 'is_active' => 'boolean',
        ]);
        $user->update($data);
        return $this->success($user);
    }

    public function destroyUser(User $user) { $user->delete(); return $this->success(null, 'User dihapus'); }

    // ─── Teachers ───
    public function teachers(Request $request)
    {
        $teachers = Teacher::with('user:id,name,email,avatar,phone')
            ->when($request->search, fn($q, $s) => $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%")))
            ->paginate($request->per_page ?? 15);
        return $this->paginatedResponse($teachers);
    }

    public function storeTeacher(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8', 'nip' => 'nullable|string|unique:teachers',
            'nuptk' => 'nullable|string|unique:teachers', 'subject_specialty' => 'nullable|string',
            'education_level' => 'in:S1,S2,S3', 'gender' => 'required|in:L,P',
            'join_date' => 'nullable|date', 'status' => 'in:PNS,honorer,kontrak',
        ]);

        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'],
            'password' => Hash::make($data['password']), 'role' => 'teacher',
        ]);

        $teacher = Teacher::create(array_merge(
            collect($data)->except(['name', 'email', 'password'])->toArray(),
            ['user_id' => $user->id]
        ));

        return $this->created($teacher->load('user:id,name,email'));
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'nip' => 'nullable|string|unique:teachers,nip,' . $teacher->id,
            'nuptk' => 'nullable|string|unique:teachers,nuptk,' . $teacher->id,
            'subject_specialty' => 'nullable|string', 'education_level' => 'in:S1,S2,S3',
            'status' => 'in:PNS,honorer,kontrak',
        ]);
        $teacher->update($data);
        return $this->success($teacher->load('user:id,name,email'));
    }

    // ─── Students ───
    public function students(Request $request)
    {
        $students = Student::with(['user:id,name,email', 'class:id,name'])
            ->when($request->class_id, fn($q, $id) => $q->where('class_id', $id))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"))->orWhere('nisn', 'like', "%{$s}%"))
            ->paginate($request->per_page ?? 15);
        return $this->paginatedResponse($students);
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8', 'nisn' => 'required|string|unique:students',
            'nis' => 'required|string|unique:students', 'class_id' => 'nullable|exists:classes,id',
            'entry_year' => 'required|integer', 'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date', 'birth_place' => 'nullable|string',
            'parent_name' => 'nullable|string', 'parent_phone' => 'nullable|string',
            'parent_email' => 'nullable|email',
        ]);

        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'],
            'password' => Hash::make($data['password']), 'role' => 'student',
        ]);

        $student = Student::create(array_merge(
            collect($data)->except(['name', 'email', 'password'])->toArray(),
            ['user_id' => $user->id]
        ));

        return $this->created($student->load(['user:id,name,email', 'class:id,name']));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $data = $request->validate([
            'nisn' => 'string|unique:students,nisn,' . $student->id,
            'nis' => 'string|unique:students,nis,' . $student->id,
            'class_id' => 'nullable|exists:classes,id', 'status' => 'in:active,graduated,transfer,dropout',
            'parent_name' => 'nullable|string', 'parent_phone' => 'nullable|string',
        ]);
        $student->update($data);
        return $this->success($student->load(['user:id,name,email', 'class:id,name']));
    }

    public function promoteStudents(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array', 'student_ids.*' => 'exists:students,id',
            'new_class_id' => 'required|exists:classes,id',
        ]);

        Student::whereIn('id', $request->student_ids)->update(['class_id' => $request->new_class_id]);
        return $this->success(null, count($request->student_ids) . ' siswa dipindahkan');
    }

    // ─── Inventory ───
    public function inventories(Request $request)
    {
        $items = Inventory::when($request->category, fn($q, $c) => $q->where('category', $c))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()->paginate($request->per_page ?? 15);
        return $this->paginatedResponse($items);
    }

    public function storeInventory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'code' => 'required|string|unique:inventories',
            'category' => 'in:furniture,electronic,book,lab_equipment,sports,other',
            'location' => 'nullable|string', 'quantity' => 'integer|min:1',
            'condition' => 'in:good,fair,poor,damaged', 'acquisition_date' => 'nullable|date',
            'acquisition_source' => 'nullable|string', 'notes' => 'nullable|string',
        ]);
        return $this->created(Inventory::create($data));
    }

    public function updateInventory(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'name' => 'string', 'code' => 'string|unique:inventories,code,' . $inventory->id,
            'category' => 'in:furniture,electronic,book,lab_equipment,sports,other',
            'location' => 'nullable|string', 'quantity' => 'integer',
            'condition' => 'in:good,fair,poor,damaged',
        ]);
        $inventory->update($data);
        return $this->success($inventory);
    }

    public function destroyInventory(Inventory $inventory) { $inventory->delete(); return $this->success(null, 'Item dihapus'); }

    // ─── Downloads ───
    public function downloads() { return $this->success(Download::latest()->get()); }

    public function storeDownload(Request $request)
    {
        $request->validate(['title' => 'required|string', 'file' => 'required|file|max:10240', 'category' => 'in:document,form,report,other', 'is_public' => 'boolean']);
        $file = $request->file('file');
        $path = $file->store('downloads', 'public');

        return $this->created(Download::create([
            'title' => $request->title, 'description' => $request->description,
            'file_path' => $path, 'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(), 'category' => $request->category ?? 'document',
            'is_public' => $request->is_public ?? true, 'uploaded_by' => $request->user()->id,
        ]));
    }

    public function updateDownload(Request $request, Download $download)
    {
        $data = $request->validate(['title' => 'string', 'description' => 'nullable|string', 'category' => 'in:document,form,report,other', 'is_public' => 'boolean']);
        $download->update($data);
        return $this->success($download);
    }

    public function destroyDownload(Download $download) { $download->delete(); return $this->success(null, 'File dihapus'); }

    // ─── Alumni ───
    public function alumni(Request $request)
    {
        $alumni = Alumni::when($request->year, fn($q, $y) => $q->where('graduation_year', $y))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->paginate($request->per_page ?? 15);
        return $this->paginatedResponse($alumni);
    }

    // ─── Facilities ───
    public function storeFacility(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string', 'description' => 'nullable|string',
            'category' => 'in:lab,library,sport,class,other', 'capacity' => 'nullable|integer',
            'condition' => 'in:good,fair,poor',
        ]);
        $data['slug'] = \Str::slug($data['name']);
        return $this->created(Facility::create($data));
    }

    public function updateFacility(Request $request, Facility $facility)
    {
        $data = $request->validate(['name' => 'string', 'description' => 'nullable|string', 'category' => 'in:lab,library,sport,class,other', 'capacity' => 'nullable|integer', 'condition' => 'in:good,fair,poor']);
        $facility->update($data);
        return $this->success($facility);
    }

    public function destroyFacility(Facility $facility) { $facility->delete(); return $this->success(null, 'Fasilitas dihapus'); }

    // ─── Settings ───
    public function settings() { return $this->success(Setting::all()->groupBy('group')); }

    public function updateSettings(Request $request)
    {
        $request->validate(['settings' => 'required|array', 'settings.*.key' => 'required|string', 'settings.*.value' => 'nullable']);
        foreach ($request->settings as $item) {
            Setting::setValue($item['key'], $item['value'], $item['group'] ?? 'general', $item['type'] ?? 'text');
        }
        return $this->success(null, 'Pengaturan disimpan');
    }
}
