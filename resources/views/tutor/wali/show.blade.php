<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-5">
<main class="max-w-3xl mx-auto space-y-4">
    <a href="{{ route('tutor.wali.index', ['kelas' => $classroom->id]) }}" class="text-xs font-bold text-indigo-600">&larr; {{ $classroom->name }}</a>
    <h1 class="text-lg font-extrabold">{{ $student->name }}</h1>

    @forelse($subjects as $s)
        <section class="bg-white rounded-2xl p-4 text-xs space-y-2">
            <h2 class="font-extrabold text-sm">{{ $s['name'] }} <span class="font-normal text-slate-400">· {{ $s['tutor'] }}</span></h2>
            @forelse($s['items'] as [$jenis, $judul, $status])
                <div class="flex justify-between gap-3 border-t pt-2">
                    <span><b>{{ $jenis }}</b> · {{ $judul }}</span>
                    <span class="{{ $status === null || $status === 'Alpha' ? 'text-rose-600 font-bold' : 'text-slate-600' }}">{{ $status ?? 'Belum' }}</span>
                </div>
            @empty
                <p class="text-slate-400">Belum ada data.</p>
            @endforelse
        </section>
    @empty
        <p class="text-xs text-slate-400">Belum ada mapel di kelas ini.</p>
    @endforelse
</main>
</body>
</html>
