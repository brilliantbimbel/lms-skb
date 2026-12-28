<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapel Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div class="min-h-screen flex">
    <aside class="w-60 bg-slate-900 text-slate-300 flex flex-col shrink-0">
        <div class="p-5 bg-slate-950 font-bold text-white text-sm">SKB OKU TIMUR</div>
        <nav class="flex-1 p-4 space-y-1.5 text-xs font-semibold">@include('partials.menu-wali')</nav>
        <form method="POST" action="{{ route('logout') }}" class="p-4 text-xs">
            @csrf
            <p class="font-bold text-white mb-2">{{ auth()->user()->name }}</p>
            <button class="text-slate-400 hover:text-red-400">Keluar</button>
        </form>
    </aside>

    <main class="flex-1 p-6 space-y-5">
        <div>
            <h1 class="text-xl font-extrabold">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="text-xs text-slate-500">Pilih mata pelajaran yang ingin dikelola</p>
        </div>

        @php
            $warna = ['from-indigo-500 to-blue-500', 'from-emerald-500 to-teal-500', 'from-orange-500 to-amber-500', 'from-rose-500 to-pink-500', 'from-violet-500 to-purple-500'];
        @endphp

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse(\App\Models\TeachingAssignment::with(['subject', 'classroom.program', 'classroom.students'])->where('tutor_id', auth()->id())->get() as $t)
                <a href="{{ route('tutor.materials.index', ['ampu' => $t->id]) }}" class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition">
                    <div class="h-28 p-5 bg-gradient-to-br {{ $warna[$t->subject_id % count($warna)] }} flex justify-between items-start text-white">
                        <span class="text-4xl font-extrabold opacity-90">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($t->subject->name, 0, 2)) }}</span>
                        <span class="text-[10px] font-bold bg-white/25 px-2.5 py-1 rounded-full">{{ $t->classroom->name }}</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <h3 class="font-extrabold">{{ $t->subject->name }}</h3>
                        <p class="text-xs text-slate-400">{{ $t->classroom->program->name }}</p>
                        <div class="flex justify-between text-xs pt-2 border-t">
                            <span class="text-slate-500">👤 {{ $t->classroom->students->count() }} siswa</span>
                            <span class="font-bold text-indigo-600 group-hover:translate-x-1 transition">Kelola →</span>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-400">Belum ada penugasan mengajar.</p>
            @endforelse
        </div>
    </main>
</div>
</body>
</html>
