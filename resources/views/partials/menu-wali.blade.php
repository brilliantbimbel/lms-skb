<a href="{{ route('tutor.mapel') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('tutor.wali.*') ? 'text-slate-400 hover:bg-slate-800' : 'bg-indigo-600 text-white' }}">
    📚 Mapel Saya
</a>
@if(\App\Models\Classroom::where('tutor_id', auth()->id())->exists())
    <a href="{{ route('tutor.wali.index') }}" class="block px-3.5 py-2.5 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white">
        👥 Wali Kelas
    </a>
@endif
