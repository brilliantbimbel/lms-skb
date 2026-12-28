<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $teaching->subject->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<main class="max-w-xl mx-auto p-5 space-y-4">
    <a href="{{ route('student.dashboard') }}" class="text-xs text-emerald-600 font-bold">&larr; Semua Mapel</a>
    <div>
        <h1 class="text-xl font-extrabold">{{ $teaching->subject->name }}</h1>
        <p class="text-xs text-slate-400">Tutor: {{ $teaching->tutor->name }}</p>
    </div>

    @if(session('success'))
        <div class="p-3 bg-emerald-50 text-emerald-700 rounded-xl text-xs">{{ session('success') }}</div>
    @endif

    <nav class="grid grid-cols-4 gap-2 text-center text-xs font-bold">
        @foreach(['materi' => 'Materi', 'tugas' => 'Tugas', 'daring' => 'Daring', 'evaluasi' => 'Evaluasi'] as $key => $label)
            <a href="?tab={{ $key }}" class="p-2 rounded-xl {{ $tab === $key ? 'bg-emerald-600 text-white' : 'bg-white' }}">
                {{ $label }} ({{ $items->where('type', $key)->where('done', false)->count() }})
            </a>
        @endforeach
    </nav>

    @forelse($items->where('type', $tab) as $item)
        @php $d = $item['data']; @endphp
        <div class="bg-white p-4 rounded-2xl border border-slate-200 flex justify-between items-center gap-3">
            <div>
                <h4 class="font-bold text-sm">{{ $d->title }}</h4>
                <p class="text-[11px] {{ $item['done'] ? 'text-emerald-600' : 'text-amber-600' }}">{{ $item['done'] ? '✓ Selesai' : 'Belum diselesaikan' }}</p>
            </div>
            <div class="flex gap-2 text-xs font-bold">
                @if($tab === 'materi')
                    <a href="{{ route('student.materials.show', $d->id) }}" class="text-blue-600">Pelajari</a>
                @elseif($tab === 'tugas')
                    <a href="{{ route('student.assignments.show', $d->id) }}" class="text-blue-600">Buka</a>
                @elseif($tab === 'daring')
                    <a href="{{ $d->meeting_link }}" target="_blank" class="text-blue-600">Gabung</a>
                    @unless($item['done'])
                        <form method="POST" action="{{ route('student.meetings.attend', $d->id) }}">
                            @csrf
                            <button class="text-emerald-600">Absen</button>
                        </form>
                    @endunless
                @elseif(!$item['done'])
                    <a href="{{ route('student.quizzes.take', $d->id) }}" class="text-rose-600">Kerjakan</a>
                @else
                    <a href="{{ route('student.quizzes.index') }}" class="text-slate-500">Lihat nilai</a>
                @endif
            </div>
        </div>
    @empty
        <p class="text-center text-xs text-slate-400 py-8">Belum ada data.</p>
    @endforelse
</main>
</body>
</html>
