<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // Tolak tutor yang tidak ditugaskan di mapel + kelas kuis ini
    private function authorizeQuiz(Quiz $quiz): void
    {
        abort_unless($quiz->isTaughtBy(auth()->id()), 403);
    }

    public function index()
    {
        $tutorId = auth()->id();
        $teaching = TeachingAssignment::where('tutor_id', $tutorId)->get();
        $subjects = Subject::whereIn('id', $teaching->pluck('subject_id'))->get();
        $classrooms = Classroom::with('program')->whereIn('id', $teaching->pluck('classroom_id'))->get();

        $quizzes = Quiz::with(['classroom.program', 'subject'])
            ->withCount(['questions', 'attempts'])
            ->taughtBy($tutorId)
            ->latest()
            ->get();

        return view('tutor.quizzes.index', compact('quizzes', 'subjects', 'classrooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'classroom_id'     => 'required|exists:classrooms,id',
            'subject_id'       => 'required|exists:subjects,id',
            'title'            => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:5',
            'start_time'       => 'required|date',
            'end_time'         => 'required|date|after:start_time',
            'description'      => 'nullable|string',
        ]);

        $allowed = TeachingAssignment::where('tutor_id', auth()->id())
            ->where('subject_id', $data['subject_id'])
            ->where('classroom_id', $data['classroom_id'])
            ->exists();

        if (!$allowed) {
            return back()->withInput()->withErrors(['classroom_id' => 'Anda tidak ditugaskan mengajar mapel tersebut di kelas itu.']);
        }

        Quiz::create($data + ['user_id' => auth()->id()]);

        return redirect()->back()->with('success', 'Paket Soal Evaluasi berhasil dibuat!');
    }

    public function destroy(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $quiz->delete();

        return redirect()->back()->with('success', 'Paket Evaluasi berhasil dihapus!');
    }

    public function questions(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $questions = Question::where('quiz_id', $quiz->id)->latest()->get();

        return view('tutor.quizzes.questions', compact('quiz', 'questions'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $data = $request->validate([
            'question_text'  => 'required|string',
            'type'           => 'required|in:multiple_choice,essay',
            'score_weight'   => 'required|integer|min:1',
            'option_a'       => 'required_if:type,multiple_choice|nullable|string',
            'option_b'       => 'required_if:type,multiple_choice|nullable|string',
            'option_c'       => 'required_if:type,multiple_choice|nullable|string',
            'option_d'       => 'required_if:type,multiple_choice|nullable|string',
            'correct_answer' => 'required_if:type,multiple_choice|nullable|in:a,b,c,d',
        ]);

        Question::create($data + ['quiz_id' => $quiz->id]);

        return redirect()->back()->with('success', 'Soal berhasil ditambahkan!');
    }

    public function destroyQuestion(Question $question)
    {
        $this->authorizeQuiz(Quiz::findOrFail($question->quiz_id));
        $question->delete();

        return redirect()->back()->with('success', 'Soal berhasil dihapus!');
    }

    // Rekap Nilai Siswa
    public function results(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $hasEssay = Question::where('quiz_id', $quiz->id)->where('type', 'essay')->exists();

        $attempts = QuizAttempt::with(['student', 'answers.question'])
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->get();

        return view('tutor.quizzes.results', compact('quiz', 'attempts', 'hasEssay'));
    }

    // Halaman Pemeriksaan Essay per Siswa
    public function showReview(QuizAttempt $attempt)
    {
        $this->authorizeQuiz($attempt->quiz);
        $attempt->load(['student', 'quiz', 'answers.question']);

        return view('tutor.quizzes.review', compact('attempt'));
    }

    // Simpan Nilai Essay dari Tutor
    public function gradeEssay(Request $request, QuizAttempt $attempt)
    {
        $this->authorizeQuiz($attempt->quiz);

        $request->validate([
            'grades'   => 'required|array',
            'grades.*' => 'required|integer|min:0',
        ]);

        foreach ($request->grades as $answerId => $score) {
            // Hanya jawaban milik pengerjaan ini
            $answer = QuizAnswer::where('quiz_attempt_id', $attempt->id)->find($answerId);
            if ($answer) {
                $answer->update(['score_given' => min($score, $answer->question->score_weight)]);
            }
        }

        $totalScore = QuizAnswer::where('quiz_attempt_id', $attempt->id)->sum('score_given');
        $attempt->update(['total_score' => $totalScore]);

        return redirect()->route('tutor.quizzes.results', $attempt->quiz_id)->with('success', 'Nilai Essay berhasil disimpan!');
    }

    // Reset Ujian Siswa (Agar Bisa Mengerjakan Ulang)
    public function resetAttempt(QuizAttempt $attempt)
    {
        $this->authorizeQuiz($attempt->quiz);
        $attempt->delete();

        return redirect()->back()->with('success', 'Pengerjaan kuis siswa berhasil direset! Siswa dapat mengerjakan kembali.');
    }
}
