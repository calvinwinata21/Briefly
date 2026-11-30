<x-layouts.guest title="Masuk : Briefly">
    <style>
        .login-split-card {
            box-shadow:
                0 0 0 1px rgba(251, 191, 36, 0.32),
                0 0 42px -10px rgba(0, 51, 102, 0.85),
                0 0 36px -14px rgba(245, 158, 11, 0.35);
        }

        @media (min-width: 768px) {
            .login-diagonal-panel {
                clip-path: polygon(18% 0, 100% 0, 100% 100%, 0 100%);
            }
        }

        /* Remove any global input border/box so only the outer wrapper shows */
        .login-input {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
            outline: none !important;
            ring: none !important;
        }
        .login-input:focus {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        /* Prevent browser autofill from turning dark inputs white */
        .login-input:-webkit-autofill,
        .login-input:-webkit-autofill:hover,
        .login-input:-webkit-autofill:focus,
        .login-input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #0f172a inset !important;
            -webkit-text-fill-color: #f8fafc !important;
            caret-color: #f8fafc;
            transition: background-color 9999s ease-out 0s;
        }
    </style>

    <div class="w-full max-w-4xl mx-auto">
        <div class="login-split-card relative rounded-2xl bg-[#0B101D] overflow-hidden grid grid-cols-1 md:grid-cols-12">

            <!-- Left Column: Login Form -->
            <div class="md:col-span-6 p-8 sm:p-10 lg:p-12 flex flex-col justify-center relative z-10">
                <div class="text-center md:text-left mb-8">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Masuk</h1>
                    <p class="text-xs text-slate-400 mt-1">Gunakan akun organisasi Anda untuk melanjutkan.</p>
                </div>

                <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Alamat Email</label>
                        <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0f172a] border border-slate-700/80 focus-within:border-amber-400/80 focus-within:ring-2 focus-within:ring-amber-400/15 transition-all">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                autocomplete="username" spellcheck="false" enterkeyhint="next" required autofocus
                                class="login-input w-full bg-transparent text-sm text-white placeholder-slate-500 focus:outline-none"
                                placeholder="nama@himpunan.or.id">
                        </div>
                        @error('email')
                            <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Kata Sandi</label>
                        <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0f172a] border border-slate-700/80 focus-within:border-amber-400/80 focus-within:ring-2 focus-within:ring-amber-400/15 transition-all">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input type="password" id="password" name="password"
                                autocomplete="current-password" enterkeyhint="done" required
                                class="login-input w-full bg-transparent text-sm text-white placeholder-slate-500 focus:outline-none"
                                placeholder="••••••••">
                            <button type="button" id="toggle-password-btn" aria-label="Tampilkan kata sandi" aria-pressed="false"
                                class="text-slate-400 hover:text-amber-300 transition-colors cursor-pointer shrink-0">
                                <svg id="eye-icon-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-icon-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-amber-400 focus:ring-0 w-4 h-4 cursor-pointer">
                            <span class="text-xs text-slate-400">Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Pill Submit Button -->
                    <button type="submit"
                        class="w-full py-3 px-6 rounded-full bg-gradient-to-r from-[#003366] via-[#004488] to-indigo-700 hover:brightness-110 text-white text-sm font-semibold border border-amber-400/40 shadow-lg shadow-[#003366]/40 transition-all cursor-pointer">
                        Masuk ke Sistem
                    </button>
                </form>

                <!-- Single Button to Demo Accounts Selection Page -->
                <div class="mt-6 pt-5 border-t border-slate-800/80 text-center space-y-2">
                    <a href="{{ route('login.demo') }}"
                       class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-slate-900/90 hover:bg-slate-800 border border-slate-700 hover:border-amber-400/40 text-xs font-semibold text-amber-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Pilih Akun Demo (Evaluasi Sistem)</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: Diagonal Brand Welcome Panel -->
            <div class="md:col-span-6 login-diagonal-panel relative bg-gradient-to-br from-[#003366] via-indigo-900 to-[#0B101D] p-8 sm:p-10 lg:p-12 flex flex-col justify-center items-start md:items-end text-left md:text-right border-t md:border-t-0 border-amber-400/20">
                <!-- Subtle Decorative Glow -->
                <div class="pointer-events-none absolute -bottom-16 -right-16 w-64 h-64 rounded-full bg-amber-400/15 blur-3xl" aria-hidden="true"></div>

                <div class="relative z-10 max-w-xs space-y-4 md:pl-8">
                    <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-slate-950/60 border border-amber-400/40 text-amber-400 shadow-sm">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white uppercase">
                        Selamat Datang!
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed">
                        Masuk ke <strong class="text-amber-300 font-semibold">Briefly</strong> untuk mengajukan brief konten divisi, menghasilkan draf slide & copywriting otomatis, serta melakukan review Human-in-the-Loop.
                    </p>

                    <div class="pt-3">
                        <a href="{{ url('/') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-950/60 hover:bg-slate-950/90 border border-white/15 hover:border-amber-400/50 text-xs font-semibold text-amber-300 hover:text-amber-200 shadow-sm transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-password-btn');
            const eyeOpen = document.getElementById('eye-icon-open');
            const eyeClosed = document.getElementById('eye-icon-closed');

            if (passwordInput && toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    eyeOpen?.classList.toggle('hidden', isHidden);
                    eyeClosed?.classList.toggle('hidden', !isHidden);
                });
            }
        });
    </script>
</x-layouts.guest>
