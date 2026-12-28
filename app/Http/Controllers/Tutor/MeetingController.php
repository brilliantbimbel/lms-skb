<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\OnlineMeeting;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    // Tolak tutor yang tidak ditugaskan di mapel + kelas pertemuan ini
    private function authorizeMeeting(OnlineMeeting $meeting): void
    {
        abort_unless($meeting->isTaughtBy(auth()->id()), 403);
    }

    public function index()
    {
        $tutorId = auth()->id();
        $teaching = TeachingAssignment::where('tutor_id', $tutorId)->get();
        $subjects = Subject::whereIn('id', $teaching->pluck('subject_id'))->get();
        $classrooms = Classroom::with('program')->whereIn('id', $teaching->pluck('classroom_id'))->get();

        $meetings = OnlineMeeting::with(['classroom.program', 'subject'])
            ->withCount('attendances')
            ->taughtBy($tutorId)
            ->latest()
            ->get();

        return view('tutor.meetings.index', compact('meetings', 'subjects', 'classrooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id'   => 'required|exists:subjects,id',
            'title'        => 'required|string|max:255',
            'meeting_link' => 'required|url',
            'start_time'   => 'required|date',
            'end_time'     => 'required|date|after:start_time',
            'notes'        => 'nullable|string',
        ]);

        $allowed = TeachingAssignment::where('tutor_id', auth()->id())
            ->where('subject_id', $data['subject_id'])
            ->where('classroom_id', $data['classroom_id'])
            ->exists();

        if (!$allowed) {
            return back()->withInput()->withErrors(['classroom_id' => 'Anda tidak ditugaskan mengajar mapel tersebut di kelas itu.']);
        }

        OnlineMeeting::create($data + ['user_id' => auth()->id()]);

        return redirect()->back()->with('success', 'Jadwal Pertemuan Daring & Link Meet berhasil disimpan!');
    }

    public function destroy(OnlineMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);
        $meeting->delete();

        return redirect()->back()->with('success', 'Pertemuan Daring berhasil dihapus!');
    }

    public function showAttendance(OnlineMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);

        $students = User::where('role', 'siswa')
            ->where('classroom_id', $meeting->classroom_id)
            ->get();

        $attendances = Attendance::where('online_meeting_id', $meeting->id)
            ->get()
            ->keyBy('student_id');

        return view('tutor.meetings.attendance', compact('meeting', 'students', 'attendances'));
    }

    public function updateAttendance(Request $request, OnlineMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);

        $request->validate([
            'attendances'          => 'required|array',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        // Hanya siswa di kelas pertemuan ini yang boleh dicatat
        $studentIds = User::where('role', 'siswa')
            ->where('classroom_id', $meeting->classroom_id)
            ->pluck('id')
            ->all();

        foreach ($request->attendances as $studentId => $data) {
            if (!in_array($studentId, $studentIds)) {
                continue;
            }

            Attendance::updateOrCreate(
                ['online_meeting_id' => $meeting->id, 'student_id' => $studentId],
                ['status' => $data['status'], 'notes' => $data['notes'] ?? null]
            );
        }

        return redirect()->back()->with('success', 'Rekap Presensi / Kehadiran berhasil diperbarui!');
    }
}
