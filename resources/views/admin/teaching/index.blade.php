<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Mengajar</title>
        <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-6">
<div class="max-w-4xl mx-auto space-y-4 text-sm">
    <a href="{{ route('admin.programs.index') }}" class="text-blue-600">&larr; Kembali</a>
    <h1 class="text-lg font-bold">Penugasan Mengajar</h1>

    @if(session('success'))
        <div class="p-3 bg-emerald-50 text-emerald-700 rounded-xl">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-3 bg-rose-50 text-rose-700 rounded-xl">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.teaching.store') }}" class="bg-white p-4 rounded-2xl grid md:grid-cols-4 gap-2">
        @csrf
        <select name="tutor_id" required class="border rounded-xl p-2">
            <option value="">-- Tutor --</option>
            @foreach($tutors as $t)
                <option value="{{ $t->id }}">{{ $t->name }}</option>
            @endforeach
        </select>
                <select id="subject-select" name="subject_id" required autocomplete="off">
            <option value="">-- Mapel --</option>
            @foreach($subjects as $s)
                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->program->name ?? 'Umum' }})</option>
            @endforeach
        </select>
                <select id="classroom-select" name="classroom_id" required class="border rounded-xl p-2">
            <option value="">-- Kelas --</option>
            @foreach($classrooms as $c)
                <option value="{{ $c->id }}" data-program="{{ $c->program_id }}">{{ $c->name }} ({{ $c->program->name }})</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white rounded-xl font-bold p-2">Simpan</button>
    </form>

    <table class="w-full bg-white rounded-2xl text-left">
        <tr class="border-b">
            <th class="p-3">Kelas</th><th class="p-3">Mapel</th><th class="p-3">Tutor</th><th class="p-3">Aksi</th>
        </tr>
        @forelse($items as $item)
            <tr class="border-b">
                <td class="p-3">{{ $item->classroom->name }}</td>
                <td class="p-3">{{ $item->subject->name }}</td>
                                <td class="p-3">
                    <form method="POST" action="{{ route('admin.teaching.store') }}" class="flex gap-2" onsubmit="return confirm('Ganti guru untuk mapel dan kelas ini?')">
                        @csrf
                        <input type="hidden" name="subject_id" value="{{ $item->subject_id }}">
                        <input type="hidden" name="classroom_id" value="{{ $item->classroom_id }}">
                        <select name="tutor_id" required class="border rounded-lg p-1">
                            @foreach($tutors as $t)
                                <option value="{{ $t->id }}" @selected($t->id == $item->tutor_id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                        <button class="text-blue-600 font-bold">Ubah</button>
                    </form>
                </td>
                <td class="p-3">
                    <form method="POST" action="{{ route('admin.teaching.destroy', $item->id) }}" onsubmit="return confirm('Hapus penugasan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-rose-600 font-bold">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-slate-400">Belum ada penugasan.</td></tr>
        @endforelse
    </table>
</div>
<script>
    const subjectPrograms = {{ Js::from($subjects->pluck('program_id', 'id')) }};
    const classSelect = document.getElementById('classroom-select');
    const allClasses = Array.from(classSelect.options);

    function filterClasses(subjectId) {
        const program = subjectPrograms[subjectId];
        // Opsi kosong selalu tampil; mapel "Umum" menampilkan semua kelas
        const visible = allClasses.filter(o => !o.value || !program || o.dataset.program == program);
        classSelect.replaceChildren(...visible);
        classSelect.value = '';
    }

    new TomSelect('#subject-select', {
        maxOptions: null,
        placeholder: 'Ketik nama mapel...',
        onChange: filterClasses
    });
</script>
</body>
</html>
