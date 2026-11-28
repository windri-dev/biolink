@extends('layouts.admin')

@section('title', 'Tambah Pengguna Baru — Super Admin')

@section('content')
<div class=\"max-w-4xl mx-auto space-y-6\">

    <!-- Breadcrumb & Back Button -->
    <div class=\"flex items-center justify-between gap-4\">
        <div class=\"flex items-center gap-2 text-xs text-zinc-400 font-medium\">
            <a href=\"{{ route('admin.dashboard') }}\" class=\"hover:text-white transition-colors\">Studio</a>
            <i data-lucide=\"chevron-right\" class=\"w-3.5 h-3.5 text-zinc-600\"></i>
            <a href=\"{{ route('admin.master.index') }}\" class=\"hover:text-white transition-colors\">Master Kontrol</a>
            <i data-lucide=\"chevron-right\" class=\"w-3.5 h-3.5 text-zinc-600\"></i>
            <span class=\"text-sky-400 font-bold\">Tambah Pengguna Baru</span>
        </div>

        <a href=\"{{ route('admin.master.index') }}\" class=\"text-xs font-semibold px-3 py-1.5 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-zinc-300 hover:text-white transition-colors inline-flex items-center gap-1.5 border border-zinc-700\">
            <i data-lucide=\"arrow-left\" class=\"w-3.5 h-3.5\"></i>
            <span>Kembali ke Master Kontrol</span>
        </a>
    </div>

    <!-- Main Form Card Container -->
    <div class=\"bg-zinc-900/80 border border-zinc-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl relative overflow-hidden\">
        <!-- Ambient Glow Accent -->
        <div class=\"absolute -top-24 -right-24 w-72 h-72 bg-amber-500/10 rounded-full blur-3xl pointer-events-none\"></div>

        <!-- Card Header -->
        <div class=\"flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-800/80 pb-5\">
            <div>
                <div class=\"flex items-center gap-2 mb-1.5\">
                    <span class=\"px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 uppercase tracking-wider flex items-center gap-1\">
                        <i data-lucide=\"shield-check\" class=\"w-3 h-3 text-amber-400\"></i>
                        <span>Super Admin Restricted</span>
                    </span>
                    <span class=\"text-xs text-zinc-500 font-mono\">• Pendaftaran Tertutup</span>
                </div>
                <h1 class=\"text-xl sm:text-2xl font-black text-white tracking-tight\">Daftarkan Pengguna Baru</h1>
                <p class=\"text-xs text-zinc-400 mt-1 leading-relaxed\">
                    Platform BioLink ini menggunakan sistem pendaftaran privat. Hanya Super Admin yang berhak membuat dan mengotorisasi akun baru.
                </p>
            </div>
        </div>

        <!-- Validation Error Alert -->
        @if ($errors->any())
            <div class=\"p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs space-y-1.5\">
                <div class=\"font-bold flex items-center gap-2 text-rose-200\">
                    <i data-lucide=\"alert-circle\" class=\"w-4 h-4 text-rose-400\"></i>
                    <span>Terdapat beberapa kesalahan input:</span>
                </div>
                <ul class=\"list-disc list-inside space-y-0.5 text-[11px] text-rose-300/90 pl-1\">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Creation Form -->
        <form action=\"{{ route('admin.master.user.create') }}\" method=\"POST\" class=\"space-y-6\">
            @csrf

            <!-- Section 1: Data Identitas Pengguna -->
            <div class=\"space-y-4\">
                <h3 class=\"text-xs font-bold text-zinc-300 uppercase tracking-wider flex items-center gap-2\">
                    <i data-lucide=\"user\" class=\"w-3.5 h-3.5 text-sky-400\"></i>
                    <span>Informasi Akun & Identitas</span>
                </h3>

                <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-4\">
                    <!-- Nama Lengkap -->
                    <div class=\"space-y-1.5\">
                        <label for=\"name\" class=\"block text-xs font-bold text-zinc-300\">
                            Nama Lengkap <span class=\"text-rose-400\">*</span>
                        </label>
                        <div class=\"relative\">
                            <div class=\"absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500\">
                                <i data-lucide=\"user-check\" class=\"w-4 h-4\"></i>
                            </div>
                            <input type=\"text\" name=\"name\" id=\"name\" value=\"{{ old('name') }}\" required
                                   placeholder=\"Contoh: Alex Pratama\"
                                   class=\"w-full bg-zinc-950 border border-zinc-800 rounded-xl pl-10 pr-3.5 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-all\">
                        </div>
                    </div>

                    <!-- Alamat Email -->
                    <div class=\"space-y-1.5\">
                        <label for=\"email\" class=\"block text-xs font-bold text-zinc-300\">
                            Alamat Email <span class=\"text-rose-400\">*</span>
                        </label>
                        <div class=\"relative\">
                            <div class=\"absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500\">
                                <i data-lucide=\"mail\" class=\"w-4 h-4\"></i>
                            </div>
                            <input type=\"email\" name=\"email\" id=\"email\" value=\"{{ old('email') }}\" required
                                   placeholder=\"Contoh: alex@domain.com\"
                                   class=\"w-full bg-zinc-950 border border-zinc-800 rounded-xl pl-10 pr-3.5 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-all\">
                        </div>
                    </div>
                </div>

                <!-- Username Handle -->
                <div class=\"space-y-1.5\">
                    <label for=\"handle\" class=\"block text-xs font-bold text-zinc-300\">
                        Username / Handle Bio Link <span class=\"text-rose-400\">*</span>
                    </label>
                    <div class=\"flex rounded-xl bg-zinc-950 border border-zinc-800 focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500 transition-all overflow-hidden\">
                        <span class=\"inline-flex items-center px-3.5 bg-zinc-900 border-r border-zinc-800 text-xs font-mono text-zinc-400 select-none\">
                            {{ url('/') }}/@
                        </span>
                        <input type=\"text\" name=\"handle\" id=\"handle\" value=\"{{ old('handle') }}\" required
                               placeholder=\"username\"
                               class=\"flex-grow bg-transparent px-3 py-2.5 text-xs font-mono text-white placeholder-zinc-600 focus:outline-none min-w-0\">
                    </div>
                    <p class=\"text-[11px] text-zinc-500 font-mono\">Hanya huruf kecil, angka, tanda minus (-), dan garis bawah (_). Minimal 3 karakter.</p>
                </div>
            </div>

            <!-- Section 2: Keamanan Kata Sandi -->
            <div class=\"space-y-4 pt-2 border-t border-zinc-800/80\">
                <h3 class=\"text-xs font-bold text-zinc-300 uppercase tracking-wider flex items-center gap-2\">
                    <i data-lucide=\"key\" class=\"w-3.5 h-3.5 text-sky-400\"></i>
                    <span>Kata Sandi Akun</span>
                </h3>

                <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-4\">
                    <!-- Password -->
                    <div class=\"space-y-1.5\">
                        <label for=\"password\" class=\"block text-xs font-bold text-zinc-300\">
                            Kata Sandi <span class=\"text-rose-400\">*</span>
                        </label>
                        <div class=\"relative\">
                            <div class=\"absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500\">
                                <i data-lucide=\"lock\" class=\"w-4 h-4\"></i>
                            </div>
                            <input type=\"password\" name=\"password\" id=\"password\" required minlength=\"6\"
                                   placeholder=\"Minimal 6 karakter\"
                                   class=\"w-full bg-zinc-950 border border-zinc-800 rounded-xl pl-10 pr-3.5 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-all\">
                        </div>
                    </div>

                    <!-- Password Confirmation -->
                    <div class=\"space-y-1.5\">
                        <label for=\"password_confirmation\" class=\"block text-xs font-bold text-zinc-300\">
                            Konfirmasi Kata Sandi <span class=\"text-rose-400\">*</span>
                        </label>
                        <div class=\"relative\">
                            <div class=\"absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500\">
                                <i data-lucide=\"check-circle-2\" class=\"w-4 h-4\"></i>
                            </div>
                            <input type=\"password\" name=\"password_confirmation\" id=\"password_confirmation\" required minlength=\"6\"
                                   placeholder=\"Ketik ulang kata sandi\"
                                   class=\"w-full bg-zinc-950 border border-zinc-800 rounded-xl pl-10 pr-3.5 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-all\">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Hak Akses / Role Privileges -->
            <div class=\"space-y-3 pt-2 border-t border-zinc-800/80\">
                <h3 class=\"text-xs font-bold text-zinc-300 uppercase tracking-wider flex items-center gap-2\">
                    <i data-lucide=\"shield\" class=\"w-3.5 h-3.5 text-amber-400\"></i>
                    <span>Tingkat Hak Akses</span>
                </h3>

                <label class=\"flex items-start gap-3.5 p-4 rounded-2xl bg-zinc-950/80 border border-zinc-800 hover:border-amber-500/40 transition-colors cursor-pointer group\">
                    <div class=\"pt-0.5\">
                        <input type=\"checkbox\" name=\"is_super_admin\" value=\"1\" {{ old('is_super_admin') ? 'checked' : '' }}
                               class=\"w-4 h-4 rounded border-zinc-700 bg-zinc-900 text-amber-500 focus:ring-amber-500/20 focus:ring-offset-0\">
                    </div>
                    <div>
                        <div class=\"flex items-center gap-2\">
                            <span class=\"text-xs font-bold text-white group-hover:text-amber-300 transition-colors\">Jadikan Akun Super Admin</span>
                            <span class=\"text-[9px] font-mono px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30 uppercase font-bold\">Privileged</span>
                        </div>
                        <p class=\"text-[11px] text-zinc-400 mt-1 leading-relaxed\">
                            Jika dicentang, pengguna ini akan memiliki akses penuh ke menu Master Kontrol, mampu mengaudit tautan seluruh pengguna, menangguhkan akun, dan mendaftarkan pengguna baru lainnya.
                        </p>
                    </div>
                </label>
            </div>

            <!-- Action Buttons -->
            <div class=\"flex items-center justify-end gap-3 pt-4 border-t border-zinc-800/80\">
                <a href=\"{{ route('admin.master.index') }}\"
                   class=\"px-4 py-2.5 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-zinc-300 hover:text-white text-xs font-semibold border border-zinc-700 transition-colors\">
                    Batal
                </a>
                <button type=\"submit\"
                        class=\"px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 via-sky-600 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white text-xs font-bold transition-all shadow-lg shadow-sky-500/25 inline-flex items-center gap-2\">
                    <i data-lucide=\"user-plus\" class=\"w-4 h-4\"></i>
                    <span>Daftarkan Pengguna Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
