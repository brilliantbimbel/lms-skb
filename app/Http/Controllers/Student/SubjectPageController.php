<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, Attendance, Material, OnlineMeeting, Quiz, QuizAttempt, Submission, TeachingAssignment};
use Illuminate\Support\Facades\DB;

class SubjectPageController extends Controller
{
    public function index()
    {
        $classroom = auth()->user()->classroom;
        if (!$classroom) {
            return view('student.no_class');
        }

        $teaching = TeachingAssignment::with(['subject', 'tutor'])
            ->where('classroom_id', $classroom->id)->get();
        // Hanya hitung mapel yang punya penugasan
        $items = $this->items($classroom->id)
            ->whereIn('subject_id', $teaching->pluck('subject_id'));

        return view('student.dashboard', compact('classroom', 'teaching', 'items'));
    }

    public function show($subject)
    {
        $classroom = auth()->user()->classroom;
        abort_unless($classroom, 404);

        $teaching = TeachingAssignment::with(['subject', 'tutor'])
            ->where('classroom_id', $classroom->id)
            ->where('subject_id', $subject)->firstOrFail();

        $items = $this->items($classroom->id)->where('subject_id', $teaching->subject_id);
        $tab = request('tab', 'materi');

        return view('student.subject', compact('teaching', 'items', 'tab'));
    }

    // Semua konten kelas beserta status selesai/belum milik siswa ini
    private function items($classroomId)
    {
        $id = auth()->id();
        $read = DB::table('material_reads')->where('user_id', $id)->pluck('material_id');
        $sent = Submission::where('student_id', $id)->pluck('assignment_id');
        $present = Attendance::where('student_id', $id)->where('status', '!=', 'alpha')->pluck('online_meeting_id');
        $finished = QuizAttempt::where('student_id', $id)->whereNotNull('completed_at')->pluck('quiz_id');

        $map = fn ($model, $type, $done) => $model::where('classroom_id', $classroomId)->latest()->get()
            ->toBase()
            ->map(fn ($m) => [
                'type' => $type,
                'subject_id' => $m->subject_id,
                'done' => $done->contains($m->id),
                'data' => $m,
            ]);

        return $map(Material::class, 'materi', $read)
            ->concat($map(Assignment::class, 'tugas', $sent))
            ->concat($map(OnlineMeeting::class, 'daring', $present))
            ->concat($map(Quiz::class, 'evaluasi', $finished));
    }
}
