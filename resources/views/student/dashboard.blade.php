<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga Belajar - SKB OKU TIMUR</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="bg-slate-900 text-white px-5 py-4 flex items-center justify-between sticky top-0 z-20 shadow-md">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-emerald-600 rounded-xl flex items-center justify-center font-bold text-sm text-white shadow-sm">
                SKB
            </div>
            <div>
                <h2 class="text-xs font-bold leading-tight">SKB OKU TIMUR</h2>
                <p class="text-[10px] text-slate-400">Portal Warga Belajar</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
    <div class="text-right hidden sm:block">
        <p class="text-xs font-bold">{{ Auth::user()->name }}</p>
        <p class="text-[10px] text-emerald-400 font-semibold">{{ $classroom->name }}</p>
    </div>
    @include('partials.profil-siswa')
</div>
    </header>

    <!-- Content -->
    <main class="max-w-xl mx-auto w-full p-5 space-y-5 flex-1">

        @if(session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-semibold shadow-sm">
                {{ session('success') }}
            </div>
        @endif

       <div class="bg-emerald-600 rounded-3xl p-5 text-white space-y-2">
    <p class="text-[11px] font-bold">{{ $classroom->program->name }} · {{ $classroom->name }}</p>
    <h1 class="text-xl font-extrabold">Halo, {{ Auth::user()->name }} 👋</h1>
    <p class="text-xs">Wali Kelas: <b>{{ $classroom->tutor->name ?? 'Belum ditentukan' }}</b></p>
    @php $persen = $items->count() ? round($items->where('done', true)->count() / $items->count() * 100) : 0; @endphp
    <p class="text-xs">Progres belajar: {{ $persen }}%</p>
    <div class="h-2 bg-white/30 rounded-full"><div class="h-2 bg-white rounded-full" style="width: {{ $persen }}%"></div></div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @forelse($teaching as $t)
        @php
            $milik = $items->where('subject_id', $t->subject_id);
            $belum = $milik->where('done', false)->countBy('type');
            $p = $milik->count() ? round($milik->where('done', true)->count() / $milik->count() * 100) : 0;
        @endphp
        <a href="{{ route('student.subjects.show', $t->subject_id) }}" class="bg-white p-5 rounded-3xl border-2 border-emerald-100 border-t-8 border-t-emerald-500 hover:border-emerald-400 hover:border-t-emerald-600 hover:shadow-lg hover:-translate-y-0.5 transition shadow-sm space-y-2">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 flex items-center justify-center text-2xl">📘</div>
            <h3 class="font-extrabold text-base tracking-tight text-emerald-800">{{ $t->subject->name }}</h3>
            <p class="text-[11px] text-slate-400">Tutor: {{ $t->tutor->name }}</p>
            <div class="h-2 bg-slate-100 rounded-full"><div class="h-2 bg-emerald-500 rounded-full" style="width: {{ $p }}%"></div></div>
            @if($milik->isEmpty())
                <p class="text-[11px] text-slate-400">Belum ada materi atau tugas</p>
            @elseif($belum->isEmpty())
                <p class="text-[11px] font-bold text-emerald-600">✓ Semua selesai</p>
            @else
                <p class="text-[11px] font-bold text-amber-600">Belum: {{ $belum->map(fn ($n, $jenis) => "$n $jenis")->implode(', ') }}</p>
            @endif
        </a>
    @empty
        <p class="text-xs text-slate-400">Belum ada mata pelajaran untuk kelas ini.</p>
    @endforelse
</div>

    </main>

</body>
</html>
