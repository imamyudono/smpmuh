<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GradeWeight;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeWeightController extends Controller
{
    public function index()
    {
        $isGuru = auth()->user()->hasRole('guru');
        
        if ($isGuru) {
            $teacherSchedules = \App\Models\Schedule::where('teacher_id', auth()->id())->get();
            $mySubjectIds = $teacherSchedules->pluck('subject_id')->unique()->toArray();
            $subjects = Subject::whereIn('id', $mySubjectIds)->where('is_active', true)->orderBy('name')->get();
        } else {
            $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        }

        $weights = GradeWeight::where('teacher_id', auth()->id())->get()->keyBy('subject_id');

        return view('dashboard.grades.weights', compact('subjects', 'weights'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'weights' => 'required|array',
            'weights.*.subject_id' => 'required|exists:subjects,id',
            'weights.*.attendance' => 'required|integer|min:0|max:100',
            'weights.*.daily' => 'required|integer|min:0|max:100',
            'weights.*.assignment' => 'required|integer|min:0|max:100',
            'weights.*.uts' => 'required|integer|min:0|max:100',
            'weights.*.uas' => 'required|integer|min:0|max:100',
        ]);

        foreach ($request->weights as $data) {
            $total = $data['attendance'] + $data['daily'] + $data['assignment'] + $data['uts'] + $data['uas'];
            if ($total != 100) {
                $subject = Subject::find($data['subject_id']);
                return back()->withErrors(['weights' => "Total bobot untuk mapel {$subject->name} harus 100% (saat ini {$total}%)."])->withInput();
            }
            
            GradeWeight::updateOrCreate(
                [
                    'teacher_id' => auth()->id(),
                    'subject_id' => $data['subject_id']
                ],
                [
                    'weight_attendance' => $data['attendance'],
                    'weight_daily' => $data['daily'],
                    'weight_assignment' => $data['assignment'],
                    'weight_uts' => $data['uts'],
                    'weight_uas' => $data['uas'],
                ]
            );
        }

        return back()->with('success', 'Bobot penilaian berhasil disimpan.');
    }
}
