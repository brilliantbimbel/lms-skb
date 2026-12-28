@php
    $ampu = \App\Models\TeachingAssignment::with(['subject', 'classroom'])
        ->where('tutor_id', auth()->id())->find((int) request('ampu'));
@endphp

@if($ampu)
    <div class="bg-white p-4 rounded-2xl border border-slate-200 space-y-2 text-xs">
        <p class="font-extrabold">{{ $ampu->subject->name }} · {{ $ampu->classroom->name }}
            <a href="{{ route('tutor.mapel') }}" class="ml-2 text-indigo-600">Ganti mapel</a></p>
        <div class="flex gap-2">
            @foreach(['materials' => 'Materi', 'assignments' => 'Tugas', 'meetings' => 'Daring', 'quizzes' => 'Evaluasi'] as $key => $label)
                <a href="{{ route("tutor.$key.index", ['ampu' => $ampu->id]) }}" class="px-3 py-1.5 rounded-xl font-bold {{ request()->routeIs("tutor.$key.index") ? 'bg-indigo-600 text-white' : 'bg-slate-100' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <script>
    // Form tambah otomatis terisi mapel dan kelas yang sedang dibuka
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('select[name="subject_id"]').forEach(mapel => {
            const kelas = mapel.form.querySelector('select[name="classroom_id"]');
            if (!kelas) return;
            mapel.value = '{{ $ampu->subject_id }}';
            mapel.dispatchEvent(new Event('change'));
            kelas.value = '{{ $ampu->classroom_id }}';
        });
    });
    </script>
@endif
