@php
    $pasangan = \App\Models\TeachingAssignment::where('tutor_id', auth()->id())
        ->get()
        ->groupBy('subject_id')
        ->map(fn ($item) => $item->pluck('classroom_id'));
@endphp

<script>
(() => {
    const pasangan = {{ Js::from($pasangan) }};

    document.querySelectorAll('form').forEach(form => {
        const mapel = form.querySelector('select[name="subject_id"]');
        const kelas = form.querySelector('select[name="classroom_id"]');
        if (!mapel || !kelas) return;

        const semuaKelas = Array.from(kelas.options);

        const saring = () => {
            const boleh = (pasangan[mapel.value] || []).map(String);
            const sebelumnya = kelas.value;
            const tampil = semuaKelas.filter(o => !o.value || boleh.includes(o.value));

            kelas.replaceChildren(...tampil);
            if (tampil.some(o => o.value === sebelumnya)) kelas.value = sebelumnya;
        };

        mapel.addEventListener('change', saring);
        saring();
    });
})();
</script>
