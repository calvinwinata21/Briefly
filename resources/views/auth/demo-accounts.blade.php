<x-layouts.guest title="Pilih Akun Demo : Briefly">
    <div class="w-full max-w-lg mx-auto space-y-5">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#003366] border border-amber-400/35 text-amber-400 shadow-xs">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Pilih Akun Demo</h1>
            <p class="text-xs text-slate-400">Akses cepat untuk evaluasi sistem berdasarkan peran dan divisi.</p>
        </div>

        <div class="surface-card rounded-2xl p-6 space-y-5 border border-slate-800">
            <!-- Admin & Designer -->
            <div class="space-y-2">
                <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                    Manajemen & Desain
                </div>

                <form method="POST" action="{{ route('switch.role') }}">
                    @csrf
                    <input type="hidden" name="role" value="admin">
                    <button type="submit" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl bg-amber-500/10 hover:bg-amber-500/15 border border-amber-500/25 text-amber-200 text-xs transition-colors cursor-pointer">
                        <span class="font-semibold">Administrator</span>
                        <span class="text-[11px] font-mono text-amber-400/80">admin@himpunan.or.id</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('switch.role') }}">
                    @csrf
                    <input type="hidden" name="role" value="designer">
                    <button type="submit" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl bg-indigo-500/10 hover:bg-indigo-500/15 border border-indigo-500/25 text-indigo-200 text-xs transition-colors cursor-pointer">
                        <span class="font-semibold">Lead Designer (HITL)</span>
                        <span class="text-[11px] font-mono text-indigo-400/80">designer@himpunan.or.id</span>
                    </button>
                </form>
            </div>

            <!-- 5 Requester Divisions -->
            <div class="space-y-2 pt-3 border-t border-slate-800">
                <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                    Requester — Pilih Divisi
                </div>
                <div class="grid grid-cols-1 gap-2">
                    @foreach(\App\Models\User::REQUESTER_DIVISIONS as $div)
                        <form method="POST" action="{{ route('switch.role') }}">
                            @csrf
                            <input type="hidden" name="role" value="requester:{{ $div }}">
                            <button type="submit" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/15 border border-emerald-500/25 text-emerald-200 text-xs transition-colors cursor-pointer">
                                <span class="font-semibold">Divisi {{ $div }}</span>
                                <span class="text-[11px] font-mono text-emerald-400/80">{{ strtolower($div) }}@himpunan.or.id</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 border-t border-slate-800">
                <a href="{{ route('login') }}"
                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 hover:border-amber-400/40 text-xs font-semibold text-slate-200 hover:text-white transition-all">
                    <svg class="w-3.5 h-3.5 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Form Login</span>
                </a>
            </div>
        </div>
    </div>
</x-layouts.guest>
