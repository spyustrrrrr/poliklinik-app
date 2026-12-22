<x-layouts.app title="Profile">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Profile</h2>
    </div>

    {{-- Info akun --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-6 max-w-2xl">
        <div class="card-body p-6 text-sm">
            <div class="flex gap-2 mb-2">
                <span class="w-28 text-slate-500 font-medium">Nama</span>
                <span class="text-slate-800 font-semibold">{{ $user->nama }}</span>
            </div>
            <div class="flex gap-2 mb-2">
                <span class="w-28 text-slate-500 font-medium">Email</span>
                <span class="text-slate-800">{{ $user->email }}</span>
            </div>
            <div class="flex gap-2">
                <span class="w-28 text-slate-500 font-medium">Role</span>
                <span class="text-slate-800 capitalize">{{ $user->role }}</span>
            </div>
        </div>
    </div>

    {{-- Form ganti password --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-2xl">
        <div class="card-body p-8">

            <h3 class="font-bold text-slate-800 mb-5">
                <i class="fas fa-key mr-1"></i> Ganti Password
            </h3>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Password lama --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Password Lama <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_lama" autocomplete="current-password"
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_lama') border-red-500 @enderror">
                    @error('password_lama')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password baru --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_baru" autocomplete="new-password"
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_baru') border-red-500 @enderror">
                    @error('password_baru')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi --}}
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_baru_confirmation" autocomplete="new-password"
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none">
                </div>

                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                    <i class="fas fa-save mr-1"></i>
                    Simpan Password
                </button>
            </form>

        </div>
    </div>

</x-layouts.app>
