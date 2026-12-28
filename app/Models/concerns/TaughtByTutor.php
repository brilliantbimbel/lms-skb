<?php

namespace App\Models\Concerns;

use App\Models\TeachingAssignment;

trait TaughtByTutor
{
    // Hanya data yang mapel + kelasnya ditugaskan ke tutor ini
    public function scopeTaughtBy($query, $tutorId)
    {
        $table = $query->getModel()->getTable();

        return $query->whereExists(function ($q) use ($table, $tutorId) {
            $q->selectRaw('1')
                ->from('teaching_assignments')
                ->whereColumn('teaching_assignments.subject_id', "$table.subject_id")
                ->whereColumn('teaching_assignments.classroom_id', "$table.classroom_id")
                ->where('teaching_assignments.tutor_id', $tutorId)
                ->when((int) request('ampu'), fn ($w, $id) => $w->where('teaching_assignments.id', $id));
        });
    }

    public function isTaughtBy($tutorId): bool
    {
        return TeachingAssignment::where('tutor_id', $tutorId)
            ->where('subject_id', $this->subject_id)
            ->where('classroom_id', $this->classroom_id)
            ->exists();
    }
}
