<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, Attendance, Classroom, Material, OnlineMeeting, Quiz, QuizAnswer, QuizAttempt, Submission, TeachingAssignment};
use Illuminate\Support\Facades\DB;

class WaliKelasController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::where('tutor_id', auth()->id())->orderBy('name')->get();
        abort_if($classrooms->isEmpty(), 403, 'Anda belum menjadi wali kelas.');

        $classroom = $classrooms->firstWhere('id', (int) request('kelas')) ?? $classrooms->first();
        $subjects = TeachingAssignment::where('classroom_id', $classroom->id)->pluck('subject_id');
        $ids = fn ($model) => $model::where('classroom_id', $classroom->id)
            ->whereIn('subject_id', $subjects)->pluck('id');

        $materials = $ids(Material::class);
        $assignments = $ids(Assignment::class);
        $meetings = $ids(OnlineMeeting::class);
        $quizzes = $ids(Quiz::class);
        $started = OnlineMeeting::whereIn('id', $meetings)->where('start_time', '<=', now())->pluck('id');
        $total = $materials->count() + $assignments->count() + $meetings->count() + $quizzes->count();

        $rows = $classroom->students()->orderBy('name')->get()->map(function ($s) use ($materials, $assignments, $meetings, $quizzes, $started, $total) {
            $read = DB::table('material_reads')->where('user_id', $s->id)->whereIn('material_id', $materials)->count();
            $sent = Submission::where('student_id', $s->id)->whereIn('assignment_id', $assignments)->get();
            $present = Attendance::where('student_id', $s->id)->whereIn('online_meeting_id', $meetings)->get();
            $done = QuizAttempt::where('student_id', $s->id)->whereIn('quiz_id', $quizzes)->whereNotNull('completed_at')->get();

            $selesai = $read + $sent->count() + $present->where('status', '!=', 'alpha')->count() + $done->count();
            $hadir = $present->where('status', 'hadir')->whereIn('online_meeting_id', $started)->count();

            return [
            'id' => $s->id,
            'name' => $s->name,
                'hadir' => $started->count() ? round($hadir / $started->count() * 100) : null,
                'progres' => $total ? round($selesai / $total * 100) : null,
                'tugas' => $sent->whereNotNull('score')->avg('score'),
                'tugasPending' => $sent->whereNull('score')->count(),
                'kuis' => $done->count() ? $done->sum('total_score') : null,
                'essayPending' => QuizAnswer::whereIn('quiz_attempt_id', $done->pluck('id'))->whereNull('score_given')->exists(),
                'belum' => $total - $selesai,
            ];
        });

        return view('tutor.wali.index', compact('classrooms', 'classroom', 'rows'));
    }

        public function show(\App\Models\User $student)
    {
        $classroom = $student->classroom;
        // Hanya wali kelas dari siswa ini
        abort_unless($student->role === 'siswa' && $classroom && $classroom->tutor_id == auth()->id(), 403);

        $teaching = TeachingAssignment::with(['subject', 'tutor'])->where('classroom_id', $classroom->id)->get();

        $read = DB::table('material_reads')->where('user_id', $student->id)->pluck('material_id');
        $sent = Submission::where('student_id', $student->id)->get()->keyBy('assignment_id');
        $present = Attendance::where('student_id', $student->id)->get()->keyBy('online_meeting_id');
        $done = QuizAttempt::with('answers')->where('student_id', $student->id)->whereNotNull('completed_at')->get()->keyBy('quiz_id');

        $subjects = $teaching->map(function ($t) use ($classroom, $read, $sent, $present, $done) {
            $get = fn ($model) => $model::where('classroom_id', $classroom->id)->where('subject_id', $t->subject_id)->get();
            $items = [];

            foreach ($get(Material::class) as $m) {
                $items[] = ['Materi', $m->title, $read->contains($m->id) ? 'Sudah dibaca' : null];
            }
            foreach ($get(Assignment::class) as $a) {
                $s = $sent->get($a->id);
                $items[] = ['Tugas', $a->title, $s ? ($s->score === null ? 'Terkirim, belum dinilai' : "Nilai $s->score") : null];
            }
            foreach ($get(OnlineMeeting::class) as $mt) {
                $p = $present->get($mt->id);
                $status = $p ? ucfirst($p->status) : ($mt->start_time > now() ? 'Belum dimulai' : null);
                $items[] = ['Daring', $mt->title, $status];
            }
            foreach ($get(Quiz::class) as $q) {
                $a = $done->get($q->id);
                $status = null;
                if ($a) {
                    $status = "$a->total_score poin" . ($a->answers->whereNull('score_given')->count() ? ' (essay belum dinilai)' : '');
                }
                $items[] = ['Kuis', $q->title, $status];
            }

            return ['name' => $t->subject->name, 'tutor' => $t->tutor->name, 'items' => $items];
        });

        return view('tutor.wali.show', compact('student', 'classroom', 'subjects'));
    }
    public function rekap(Classroom $classroom)
    {
        abort_unless($classroom->tutor_id == auth()->id(), 403);

        $subjects = TeachingAssignment::with('subject')->where('classroom_id', $classroom->id)->get()->pluck('subject');
        $tasks = Assignment::where('classroom_id', $classroom->id)->pluck('subject_id', 'id');
        $quizzes = Quiz::where('classroom_id', $classroom->id)->pluck('subject_id', 'id');

        $header = ['Nama'];
        foreach ($subjects as $sub) {
            array_push($header, "$sub->name - Tugas", "$sub->name - Kuis");
        }

        $rows = $classroom->students()->orderBy('name')->get()->map(function ($s) use ($subjects, $tasks, $quizzes) {
            $sent = Submission::where('student_id', $s->id)->whereIn('assignment_id', $tasks->keys())->get();
            $done = QuizAttempt::with('answers')->where('student_id', $s->id)
                ->whereIn('quiz_id', $quizzes->keys())->whereNotNull('completed_at')->get();

            $row = [$s->name];
            foreach ($subjects as $sub) {
                $t = $sent->filter(fn ($x) => $tasks[$x->assignment_id] == $sub->id);
                $q = $done->filter(fn ($x) => $quizzes[$x->quiz_id] == $sub->id);

                $avg = $t->whereNotNull('score')->avg('score');
                $tugas = $avg === null ? '-' : (string) round($avg);
                if ($t->whereNull('score')->count()) $tugas .= ' (belum dinilai)';

                $kuis = $q->count() ? (string) $q->sum('total_score') : '-';
                if ($q->contains(fn ($x) => $x->answers->whereNull('score_given')->count() > 0)) $kuis .= ' (belum dinilai)';

                array_push($row, $tugas, $kuis);
            }
            return $row;
        });

        if (request()->boolean('unduh')) {
            return response()->streamDownload(function () use ($header, $rows) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF"); // agar huruf terbaca benar di Excel
                foreach (collect([$header])->concat($rows) as $line) {
                    // cegah teks dibaca sebagai rumus Excel
                    $line = array_map(fn ($v) => preg_match('/^[=+@]/', $v) ? "'$v" : $v, $line);
                    fputcsv($out, $line, ';');
                }
                fclose($out);
            }, "rekap-nilai-{$classroom->id}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return view('tutor.wali.rekap', compact('classroom', 'header', 'rows'));
    }

}
