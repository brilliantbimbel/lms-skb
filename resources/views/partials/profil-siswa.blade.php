<details id="menu-profil" class="relative text-slate-800">
    <summary class="list-none cursor-pointer flex items-center gap-2 p-1 pr-3 rounded-full bg-slate-800 hover:bg-slate-700 text-white">
        <span class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center font-bold text-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <span class="text-xs">▾</span>
    </summary>
    <div class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden text-xs z-30">
        <div class="p-4 border-b bg-slate-50">
            <p class="font-extrabold">{{ auth()->user()->name }}</p>
            <p class="text-slate-400">{{ '@'.auth()->user()->username }} · {{ auth()->user()->classroom?->name }}</p>
        </div>
        <button type="button" class="w-full text-left px-4 py-3 hover:bg-slate-100"
            onclick="document.getElementById('menu-profil').open = false; document.getElementById('dialog-password').showModal()">🔒 Ganti Password</button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-4 py-3 text-rose-600 hover:bg-rose-50 border-t">🚪 Keluar</button>
        </form>
    </div>
</details>

<dialog id="dialog-password" class="m-auto w-[90%] max-w-sm rounded-3xl p-6 text-slate-800 shadow-2xl backdrop:bg-slate-900/60">
    <h3 class="font-extrabold mb-3">Ganti Password</h3>
    @if(session('status') === 'password-updated')
        <p class="p-3 mb-3 bg-emerald-50 text-emerald-700 rounded-xl text-xs">Password berhasil diganti.</p>
    @endif
    @if($errors->updatePassword->any())
        <p class="p-3 mb-3 bg-rose-50 text-rose-700 rounded-xl text-xs">{{ $errors->updatePassword->first() }}</p>
    @endif
    <form method="POST" action="{{ route('password.update') }}" class="space-y-3 text-xs">
        @csrf
        @method('PUT')
        @foreach(['current_password' => 'Password lama', 'password' => 'Password baru (minimal 8 karakter)', 'password_confirmation' => 'Ulangi password baru'] as $name => $label)
            <label class="block font-bold">{{ $label }}
                <input type="password" name="{{ $name }}" required class="mt-1 w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 font-normal">
            </label>
        @endforeach
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 bg-slate-100 rounded-xl font-bold">Tutup</button>
            <button class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold">Simpan</button>
        </div>
    </form>
</dialog>

{{-- Buka kembali popup setelah disimpan, agar pesan hasilnya terlihat --}}
@if(session('status') === 'password-updated' || $errors->updatePassword->any())
    <script>document.getElementById('dialog-password').showModal();</script>
@endif
