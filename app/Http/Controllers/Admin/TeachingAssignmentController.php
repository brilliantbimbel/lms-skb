<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeachingAssignmentController extends Controller
{
    public function index()
    {
        return view('admin.teaching.index', [
            'items'      => TeachingAssignment::with(['tutor', 'subject', 'classroom.program'])->orderBy('classroom_id')->get(),
            'tutors'     => User::where('role', 'guru')->orderBy('name')->get(),
            'subjects'   => Subject::with('program')->orderBy('name')->get(),
            'classrooms' => Classroom::with('program')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tutor_id'     => ['required', Rule::exists('users', 'id')->where('role', 'guru')],
            'subject_id'   => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $subject = Subject::findOrFail($data['subject_id']);
        $classroom = Classroom::findOrFail($data['classroom_id']);

        if ($subject->program_id && $subject->program_id !== $classroom->program_id) {
            return back()->withErrors(['subject_id' => 'Mata pelajaran tidak sesuai dengan program kelas.']);
        }

        TeachingAssignment::updateOrCreate(
            ['subject_id' => $subject->id, 'classroom_id' => $classroom->id],
            ['tutor_id' => $data['tutor_id']]
        );

        return back()->with('success', 'Penugasan berhasil disimpan!');
    }

    public function destroy(TeachingAssignment $assignment)
    {
        $assignment->delete();

        return back()->with('success', 'Penugasan berhasil dihapus!');
    }
}
