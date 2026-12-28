<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Nilai {{ $classroom->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-5">
<main class="space-y-4">
    <a href="{{ route('tutor.wali.index', ['kelas' => $classroom->id]) }}" class="text-xs font-bold text-indigo-600">&larr; Kembali</a>
    <div class="flex justify-between items-center">
        <h1 class="text-lg font-extrabold">Rekap Nilai {{ $classroom->name }}</h1>
        <a href="?unduh=1" class="px-3 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold">Unduh Excel (CSV)</a>
    </div>
        @php
        $jumlahMapel = intdiv(count($header) - 1, 2);
        $pilih = max(0, min((int) request('mapel', 0), $jumlahMapel - 1));
        $kolom = 1 + $pilih * 2; // posisi kolom Tugas, Kuis ada di sebelahnya
    @endphp

    @if($jumlahMapel)
        <form method="GET">
            <select name="mapel" onchange="this.form.submit()" class="border rounded-xl p-2 text-xs bg-white">
                @for($i = 0; $i < $jumlahMapel; $i++)
                    <option value="{{ $i }}" @selected($i === $pilih)>{{ \Illuminate\Support\Str::beforeLast($header[1 + $i * 2], ' - ') }}</option>
                @endfor
            </select>
        </form>

        <div class="overflow-x-auto bg-white rounded-2xl">
            <table class="w-full text-xs text-left">
                <tr class="border-b">
                    <th class="p-3">Nama</th>
                    <th class="p-3">Rata-rata Tugas</th>
                    <th class="p-3">Total Poin Kuis</th>
                </tr>
                @foreach($rows as $row)
                    <tr class="border-b">
                        <td class="p-3 font-bold">{{ $row[0] }}</td>
                        <td class="p-3">{{ $row[$kolom] }}</td>
                        <td class="p-3">{{ $row[$kolom + 1] }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @else
        <p class="text-xs text-slate-400">Belum ada mapel di kelas ini.</p>
    @endif
</main>
</body>
</html>
