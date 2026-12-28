<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wali Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-5">
<main class="max-w-5xl mx-auto space-y-4">
    <a href="{{ route('tutor.materials.index') }}" class="text-xs font-bold text-indigo-600">&larr; Kembali</a>
    <h1 class="text-lg font-extrabold">Wali {{ $classroom->name }}</h1>
<a href="{{ route('tutor.wali.rekap', $classroom->id) }}" class="inline-block px-3 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold">Rekap Nilai</a>

    <div class="flex gap-2">
        @foreach($classrooms as $c)
            <a href="?kelas={{ $c->id }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $c->id === $classroom->id ? 'bg-indigo-600 text-white' : 'bg-white' }}">{{ $c->name }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto bg-white rounded-2xl">
        <table class="w-full text-xs text-left">
            <tr class="border-b">
                @foreach(['Nama', 'Kehadiran', 'Progres', 'Rata-rata Tugas', 'Total Poin Kuis', 'Belum Selesai'] as $judul)
                    <th class="p-3">{{ $judul }}</th>
                @endforeach
            </tr>
            @forelse($rows as $r)
                <tr class="border-b">
                    <td class="p-3 font-bold"><a href="{{ route('tutor.wali.show', $r['id']) }}" class="text-indigo-600 hover:underline">{{ $r['name'] }}</a></td>
                    @foreach(['hadir', 'progres'] as $k)
                        <td class="p-3 {{ $r[$k] !== null && $r[$k] < 60 ? 'text-rose-600 font-bold' : '' }}">{{ $r[$k] === null ? '-' : $r[$k].'%' }}</td>
                    @endforeach
                    <td class="p-3">
                        {{ $r['tugas'] === null ? '-' : round($r['tugas']) }}
                        @if($r['tugasPending']) <span class="text-amber-600">({{ $r['tugasPending'] }} belum dinilai)</span> @endif
                    </td>
                    <td class="p-3">
                        {{ $r['kuis'] ?? '-' }}
                        @if($r['essayPending']) <span class="text-amber-600">(essay belum dinilai)</span> @endif
                    </td>
                    <td class="p-3">{{ $r['belum'] }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-slate-400">Belum ada siswa.</td></tr>
            @endforelse
        </table>
    </div>
</main>
</body>
</html>
