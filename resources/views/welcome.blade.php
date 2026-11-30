<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Briefly : Asisten Produksi Media & Desain Kampus</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Landing Page Atmospheric Glows & Dot Grid */
        .landing-dot-grid {
            background-image: radial-gradient(rgba(148, 163, 184, 0.14) 1px, transparent 1px);
            background-size: 24px 24px;
            mask-image: radial-gradient(ellipse 75% 55% at 50% 15%, black 35%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 75% 55% at 50% 15%, black 35%, transparent 100%);
        }

        .hero-headline-gradient {
            background: linear-gradient(180deg, #ffffff 15%, #cbd5e1 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .glow-card-amber {
            background: radial-gradient(120% 90% at 50% 0%, rgba(245, 158, 11, 0.14) 0%, rgba(15, 23, 42, 0.92) 55%, rgba(10, 15, 29, 0.98) 100%);
            box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.22), 0 24px 60px -20px rgba(245, 158, 11, 0.18);
        }

        .glow-card-indigo {
            background: radial-gradient(120% 90% at 50% 0%, rgba(99, 102, 241, 0.18) 0%, rgba(15, 23, 42, 0.92) 55%, rgba(10, 15, 29, 0.98) 100%);
            box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.28), 0 24px 60px -20px rgba(99, 102, 241, 0.22);
        }

        .cta-glow-btn {
            box-shadow: 0 0 0 1px rgba(251, 191, 36, 0.45), 0 0 28px -4px rgba(245, 158, 11, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .cta-glow-btn:hover {
            box-shadow: 0 0 0 1px rgba(251, 191, 36, 0.75), 0 0 38px -2px rgba(245, 158, 11, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        /* Tab active underline indicator (not color alone - WCAG 1.4.1) */
        .preview-tab[aria-selected="true"] {
            color: #ffffff;
            position: relative;
        }
        .preview-tab[aria-selected="true"]::after {
            content: "";
            position: absolute;
            inset: auto 10px 0;
            border-block-end: 2px solid #fbbf24;
        }

        /* Workflow step active state */
        .workflow-step-btn[aria-current="step"] {
            background: rgba(245, 158, 11, 0.12);
            border-color: rgba(251, 191, 36, 0.45);
        }

        /* Scroll reveal: static visible by default, opt-in to motion */
        @media (prefers-reduced-motion: no-preference) {
            .reveal-on-scroll {
                opacity: 0;
                transform: translateY(18px);
                transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-on-scroll.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-[#070B14] text-slate-100 min-h-screen antialiased selection:bg-amber-400 selection:text-slate-900 overflow-x-hidden relative">

    <!-- Atmospheric Background Layers -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <!-- Dot Grid -->
        <div class="landing-dot-grid absolute inset-x-0 top-0 h-[640px]"></div>

        <!-- Left Warm Amber Orbital Glow -->
        <div class="absolute -top-24 -left-40 w-[520px] h-[520px] rounded-full bg-amber-500/15 blur-[130px]"></div>
        <!-- Right Indigo/Violet Orbital Glow -->
        <div class="absolute -top-16 -right-40 w-[560px] h-[560px] rounded-full bg-indigo-600/20 blur-[140px]"></div>
        <!-- Center Subtle Navy Glow -->
        <div class="absolute top-36 left-1/2 -translate-x-1/2 w-[680px] h-[280px] rounded-full bg-[#003366]/30 blur-[110px]"></div>
    </div>

    <main class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-16 space-y-20">

        <!-- HERO SECTION (No Navbar) -->
        <section class="text-center max-w-3xl mx-auto space-y-6">
            <!-- Brand Pill Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/90 border border-slate-700/80 shadow-lg text-xs font-medium text-slate-200">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>Briefly • AI Media Production Assistant</span>
            </div>

            <!-- Main Headline -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1] hero-headline-gradient">
                Produksi Konten Kampus<br>
                Cepat dan Terstruktur
            </h1>

            <!-- System Description -->
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Platform asisten produksi media berbasis AI untuk organisasi mahasiswa. Ubah brief mentah dari berbagai divisi menjadi draf slide korsel dan copywriting multi-channel yang patuh pada <strong class="text-white font-semibold">Brand Guideline</strong>, lengkap dengan kontrol <strong class="text-amber-300 font-semibold">Human-in-the-Loop</strong> oleh Lead Designer.
            </p>

            <!-- Single Login CTA Button -->
            <div class="pt-2">
                <a href="{{ route('login') }}"
                   class="cta-glow-btn inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-b from-[#003D7A] to-[#00264D] text-white text-sm font-semibold transition-transform hover:-translate-y-0.5 active:translate-y-0">
                    <span>Masuk ke Sistem</span>
                    <svg class="w-4 h-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            <!-- 5 Requester Divisions Strip -->
            <div class="pt-6 space-y-2.5">
                <p class="text-[11px] uppercase tracking-widest text-slate-500 font-semibold">
                    Mendukung Pengajuan Brief Lintas Divisi
                </p>
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-slate-400">
                    <span class="flex items-center gap-1.5 hover:text-slate-200 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Acara
                    </span>
                    <span class="flex items-center gap-1.5 hover:text-slate-200 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Danus
                    </span>
                    <span class="flex items-center gap-1.5 hover:text-slate-200 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> Sponsor
                    </span>
                    <span class="flex items-center gap-1.5 hover:text-slate-200 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span> Kestari
                    </span>
                    <span class="flex items-center gap-1.5 hover:text-slate-200 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Perkamjin
                    </span>
                </div>
            </div>
        </section>

        <!-- DUAL INTERACTIVE PREVIEW BENTO (Inspired by Reference Layout) -->
        <section aria-label="Simulasi Alur Kerja dan Pratinjau Output" class="grid grid-cols-1 lg:grid-cols-2 gap-6 reveal-on-scroll">

            <!-- Left Card: Interactive Workflow Stepper (Warm Amber Glow) -->
            <div class="glow-card-amber rounded-2xl p-6 sm:p-7 flex flex-col justify-between space-y-5 relative overflow-hidden">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-300">Alur Kerja Sistem</span>
                        <h2 class="text-lg sm:text-xl font-bold text-white mt-0.5">Dari Brief Mentah ke Draf Siap Sebar</h2>
                    </div>

                    <button type="button" id="workflow-autoplay-btn"
                        class="px-2.5 py-1.5 rounded-lg bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-[11px] font-medium text-slate-300 transition-colors cursor-pointer shrink-0">
                        Jeda Otomatis
                    </button>
                </div>

                <!-- 4 Interactive Steps -->
                <div class="space-y-2.5" id="workflow-steps-list">
                    <button type="button" data-step="0" aria-current="step"
                        class="workflow-step-btn w-full text-left p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/40 transition-colors cursor-pointer flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5">01</span>
                        <div>
                            <div class="text-sm font-semibold text-white">Input Brief Divisi</div>
                            <div class="text-xs text-slate-400 mt-0.5">Divisi Acara, Danus, Sponsor, Kestari, atau Perkamjin mengirim teks mentah & memilih Tone of Voice.</div>
                        </div>
                    </button>

                    <button type="button" data-step="1"
                        class="workflow-step-btn w-full text-left p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/40 transition-colors cursor-pointer flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5">02</span>
                        <div>
                            <div class="text-sm font-semibold text-white">Entity Parsing & RAG Grounding</div>
                            <div class="text-xs text-slate-400 mt-0.5">Agen AI mengekstrak tanggal, target peserta, narahubung, lalu merujuk Brand Guideline & SOP kampus.</div>
                        </div>
                    </button>

                    <button type="button" data-step="2"
                        class="workflow-step-btn w-full text-left p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/40 transition-colors cursor-pointer flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5">03</span>
                        <div>
                            <div class="text-sm font-semibold text-white">Generasi Multi-Channel & Guardrail</div>
                            <div class="text-xs text-slate-400 mt-0.5">Menghasilkan 4 struktur slide korsel + caption Instagram, WhatsApp broadcast, dan postingan LinkedIn.</div>
                        </div>
                    </button>

                    <button type="button" data-step="3"
                        class="workflow-step-btn w-full text-left p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/40 transition-colors cursor-pointer flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5">04</span>
                        <div>
                            <div class="text-sm font-semibold text-white">Review HITL & Ekspor Final</div>
                            <div class="text-xs text-slate-400 mt-0.5">Lead Designer menyunting, menyetujui (Approve), atau meminta revisi sebelum ekspor PNG, ZIP, JSON, & MD.</div>
                        </div>
                    </button>
                </div>

                <!-- Dynamic Step Status Bar -->
                <div class="p-3 rounded-xl bg-black/40 border border-white/10 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span id="workflow-status-label">Tahap 1/4: Pengajuan Brief Mentah oleh Divisi</span>
                    </div>
                    <span id="workflow-actor-badge" class="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                        Role: Requester
                    </span>
                </div>
            </div>

            <!-- Right Card: Interactive Live Output Preview (Indigo Glow) -->
            <div class="glow-card-indigo rounded-2xl p-6 sm:p-7 flex flex-col justify-start gap-5 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-indigo-300">Pratinjau Luaran AI</span>
                        <h2 class="text-lg sm:text-xl font-bold text-white mt-0.5">Simulasi Output Terstruktur</h2>
                    </div>

                    <!-- Accessible Tablist -->
                    <div role="tablist" aria-label="Pratinjau Output Briefly" class="flex items-center gap-1 p-1 rounded-xl bg-slate-950/80 border border-slate-800 text-xs font-semibold">
                        <button type="button" role="tab" id="tab-preview-slide" aria-selected="true"
                            class="preview-tab px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-colors cursor-pointer">
                            Slide Korsel
                        </button>
                        <button type="button" role="tab" id="tab-preview-copy" aria-selected="false"
                            class="preview-tab px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-colors cursor-pointer">
                            Copywriting
                        </button>
                        <button type="button" role="tab" id="tab-preview-rag" aria-selected="false"
                            class="preview-tab px-3 py-1.5 rounded-lg text-slate-400 hover:text-white transition-colors cursor-pointer">
                            RAG Rules
                        </button>
                    </div>
                </div>

                <!-- Tab Panels Wrapper -->
                <div class="w-full">
                    <!-- Tab Panel 1: Interactive Slide Carousel -->
                    <div role="tabpanel" aria-labelledby="tab-preview-slide" tabindex="0" class="flex flex-col gap-3">
                        <div class="rounded-xl p-5 border border-amber-400/25 flex flex-col justify-between min-h-[250px]"
                             style="background: linear-gradient(145deg, #003366 0%, #070B14 75%, rgba(255, 204, 0, 0.14) 100%);">
                            <div class="flex items-center justify-between text-[10px] font-mono">
                                <span class="px-2 py-0.5 rounded-full bg-black/40 border border-white/10 text-amber-300 uppercase" id="demo-slide-template">cover</span>
                                <span class="text-slate-300">Divisi Acara • <span id="demo-slide-counter">1 / 3</span></span>
                            </div>

                            <div class="my-auto py-3 space-y-2">
                                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-400 text-slate-950" id="demo-slide-kicker">Official Event</span>
                                <h3 class="text-lg sm:text-xl font-extrabold text-white leading-snug" id="demo-slide-headline">
                                    National Tech Seminar: Future of Agentic AI 2026
                                </h3>
                                <p class="text-xs text-slate-200 leading-relaxed" id="demo-slide-body">
                                    Pelaksanaan: 28 November 2026 • Auditorium Utama Kampus • Terbuka untuk seluruh mahasiswa.
                                </p>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-white/10 text-[10px] text-slate-400 font-mono">
                                <span>Brand: #003366 & #FFCC00</span>
                                <span>Instrument Sans</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="button" id="demo-slide-prev" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200 transition-colors cursor-pointer">
                                ← Slide Sebelumnya
                            </button>
                            <button type="button" id="demo-slide-next" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200 transition-colors cursor-pointer">
                                Slide Berikutnya →
                            </button>
                        </div>
                    </div>

                    <!-- Tab Panel 2: Multi-Channel Copywriting -->
                    <div role="tabpanel" aria-labelledby="tab-preview-copy" hidden>
                        <div class="space-y-3">
                            <div class="p-4 rounded-xl bg-slate-950/75 border border-indigo-500/25 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] font-semibold text-indigo-300">
                                    <span>Instagram Feed & Korsel</span>
                                    <span class="text-[10px] font-mono text-slate-400">Tone: Formal & Akademik</span>
                                </div>
                                <p class="text-xs text-white font-semibold">Siapkan dirimu menghadapi era Agentic AI bersama praktisi industri!</p>
                                <p class="text-xs text-slate-300 leading-relaxed">Himpunan Mahasiswa mengundang rekan-rekan dalam National Tech Seminar pada 28 November 2026. Dapatkan e-sertifikat resmi & sesi tanya jawab interaktif.</p>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-950/75 border border-emerald-500/25 space-y-1.5">
                                <div class="text-[11px] font-semibold text-emerald-300">Broadcast WhatsApp Group</div>
                                <p class="text-xs font-mono text-slate-300 leading-relaxed">
                                    *[UNDANGAN RESMI] National Tech Seminar 2026*<br>
                                    📅 28 November 2026 | 📍 Auditorium Kampus<br>
                                    Daftar sekarang sebelum kuota penuh!
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Panel 3: RAG Grounding Rules -->
                    <div role="tabpanel" aria-labelledby="tab-preview-rag" hidden>
                        <div class="space-y-2.5">
                            <div class="p-3.5 rounded-xl bg-slate-950/75 border border-slate-800 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-semibold text-white">Palet Warna & Tipografi Resmi</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Primary #003366 • Secondary #FFCC00 • Font Instrument Sans</div>
                                </div>
                                <span class="text-[11px] font-mono font-semibold text-amber-300">94% Match</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-950/75 border border-slate-800 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-semibold text-white">SOP Kelengkapan Brief (Guardrail)</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Wajib memuat nama acara, tanggal kegiatan, dan narahubung resmi.</div>
                                </div>
                                <span class="text-[11px] font-mono font-semibold text-emerald-300">Verified</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-950/75 border border-slate-800 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-semibold text-white">Validasi Human-in-the-Loop</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Status awal: PENDING_REVIEW hingga disetujui Lead Designer.</div>
                                </div>
                                <span class="text-[11px] font-mono font-semibold text-indigo-300">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEY FEATURES SECTION -->
        <section class="space-y-8 reveal-on-scroll">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">Fitur Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Dirancang untuk Alur Produksi Media Organisasi</h2>
                <p class="text-xs sm:text-sm text-slate-400">
                    Menghubungkan divisi pengaju, kecerdasan buatan yang terkurasi, dan kontrol kualitas desainer dalam satu workspace.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-emerald-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">5 Divisi Terintegrasi</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Acara, Danus, Sponsor, Kestari, dan Perkamjin dapat mengajukan brief secara mandiri dengan pelacakan status per divisi.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-amber-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-amber-500/15 border border-amber-500/30 text-amber-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">RAG Brand Guidelines</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        AI selalu mengambil konteks warna primer/sekunder, aturan font, dan SOP organisasi agar setiap luaran tetap seragam.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-indigo-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500/15 border border-indigo-500/30 text-indigo-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Human-in-the-Loop (HITL)</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Lead Designer dapat menyunting teks slide, mengubah caption, menyetujui, atau meminta revisi sebelum materi dipublikasikan.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-cyan-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/15 border border-cyan-500/30 text-cyan-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Copywriting Multi-Channel</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Satu brief menghasilkan paket caption Instagram, format broadcast WhatsApp Group, dan narasi LinkedIn sesuai Tone of Voice.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-blue-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-blue-500/15 border border-blue-500/30 text-blue-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Ekspor Siap Pakai</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Unduh slide visual beresolusi tinggi ke PNG, arsip ZIP seluruh slide, kontrak JSON terstruktur, atau dokumen Markdown.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-rose-500/40 transition-colors space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Guardrail Data Otomatis</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Deteksi dini jika brief belum mencantumkan tanggal atau detail penting, sehingga divisi bisa langsung merevisi sebelum diproses.
                    </p>
                </div>
            </div>
        </section>

        <!-- Minimal Footer -->
        <footer class="pt-8 border-t border-slate-800/80 text-center text-xs text-slate-500">
            Briefly : Asisten Produksi Media dan Desain Kampus • Himpunan Mahasiswa
        </footer>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Interactive Workflow Stepper with WCAG Pause/Play Control
            const stepButtons = Array.from(document.querySelectorAll('.workflow-step-btn'));
            const statusLabel = document.getElementById('workflow-status-label');
            const actorBadge = document.getElementById('workflow-actor-badge');
            const autoplayBtn = document.getElementById('workflow-autoplay-btn');

            const stepDetails = [
                { label: 'Tahap 1/4: Pengajuan Brief Mentah oleh Divisi', actor: 'Role: Requester' },
                { label: 'Tahap 2/4: Ekstraksi Entitas & Pencocokan Brand SOP', actor: 'Engine: RAG + Gemini' },
                { label: 'Tahap 3/4: Pembuatan 4 Slide Korsel & Copy Multi-Channel', actor: 'Engine: Orchestrator' },
                { label: 'Tahap 4/4: Verifikasi Lead Designer & Ekspor Aset', actor: 'Role: Designer' },
            ];

            let currentStep = 0;
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let isPlaying = !prefersReducedMotion;
            let cycleTimer = null;

            function setStep(index) {
                currentStep = index;
                stepButtons.forEach((btn, idx) => {
                    const isCurrent = idx === index;
                    btn.setAttribute('aria-current', isCurrent ? 'step' : 'false');
                    const numBadge = btn.querySelector('span');
                    if (numBadge) {
                        numBadge.className = isCurrent
                            ? 'w-6 h-6 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5'
                            : 'w-6 h-6 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 flex items-center justify-center text-xs font-mono font-bold shrink-0 mt-0.5';
                    }
                });
                if (statusLabel && actorBadge && stepDetails[index]) {
                    statusLabel.textContent = stepDetails[index].label;
                    actorBadge.textContent = stepDetails[index].actor;
                }
            }

            function startCycle() {
                stopCycle();
                if (!isPlaying) return;
                cycleTimer = setInterval(() => {
                    setStep((currentStep + 1) % stepButtons.length);
                }, 4000);
            }

            function stopCycle() {
                if (cycleTimer) {
                    clearInterval(cycleTimer);
                    cycleTimer = null;
                }
            }

            if (autoplayBtn) {
                autoplayBtn.textContent = isPlaying ? 'Jeda Otomatis' : 'Putar Otomatis';
                autoplayBtn.addEventListener('click', () => {
                    isPlaying = !isPlaying;
                    autoplayBtn.textContent = isPlaying ? 'Jeda Otomatis' : 'Putar Otomatis';
                    if (isPlaying) {
                        startCycle();
                    } else {
                        stopCycle();
                    }
                });
            }

            stepButtons.forEach((btn, idx) => {
                btn.addEventListener('click', () => {
                    setStep(idx);
                    if (isPlaying) startCycle();
                });
            });

            startCycle();

            // 2. Accessible Output Preview Tabs (Keyboard Arrow + Click)
            const tabs = Array.from(document.querySelectorAll('.preview-tab'));
            const panels = Array.from(document.querySelectorAll('[role="tabpanel"]'));

            function activateTab(selectedTab) {
                tabs.forEach((tab, idx) => {
                    const isSelected = tab === selectedTab;
                    tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    const panel = panels[idx];
                    if (panel) {
                        if (isSelected) {
                            panel.removeAttribute('hidden');
                            panel.setAttribute('tabindex', '0');
                        } else {
                            panel.setAttribute('hidden', '');
                            panel.removeAttribute('tabindex');
                        }
                    }
                });
            }

            tabs.forEach((tab, idx) => {
                tab.addEventListener('click', () => activateTab(tab));
                tab.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        const next = tabs[(idx + 1) % tabs.length];
                        next.focus();
                        activateTab(next);
                    } else if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        const prev = tabs[(idx - 1 + tabs.length) % tabs.length];
                        prev.focus();
                        activateTab(prev);
                    }
                });
            });

            // 3. Interactive Demo Slide Switcher
            const demoSlides = [
                {
                    template: 'cover',
                    kicker: 'Official Event',
                    headline: 'National Tech Seminar: Future of Agentic AI 2026',
                    body: 'Pelaksanaan: 28 November 2026 • Auditorium Utama Kampus • Terbuka untuk seluruh mahasiswa.'
                },
                {
                    template: 'content_list',
                    kicker: 'Highlight Materi',
                    headline: 'Apa yang Akan Dipelajari?',
                    body: '• Arsitektur Multi-Agent AI • Implementasi RAG untuk Organisasi • Sesi Tanya Jawab Praktisi Industri.'
                },
                {
                    template: 'cta',
                    kicker: 'Registrasi Terbuka',
                    headline: 'Amankan Kursimu Sekarang!',
                    body: 'Kuota terbatas 200 peserta • E-Sertifikat resmi • Narahubung Divisi Acara: 0812-3456-7890.'
                }
            ];

            let demoIndex = 0;
            const elTemplate = document.getElementById('demo-slide-template');
            const elCounter = document.getElementById('demo-slide-counter');
            const elKicker = document.getElementById('demo-slide-kicker');
            const elHeadline = document.getElementById('demo-slide-headline');
            const elBody = document.getElementById('demo-slide-body');

            function renderDemoSlide() {
                const s = demoSlides[demoIndex];
                if (elTemplate) elTemplate.textContent = s.template;
                if (elCounter) elCounter.textContent = `${demoIndex + 1} / ${demoSlides.length}`;
                if (elKicker) elKicker.textContent = s.kicker;
                if (elHeadline) elHeadline.textContent = s.headline;
                if (elBody) elBody.textContent = s.body;
            }

            document.getElementById('demo-slide-prev')?.addEventListener('click', () => {
                demoIndex = (demoIndex - 1 + demoSlides.length) % demoSlides.length;
                renderDemoSlide();
            });

            document.getElementById('demo-slide-next')?.addEventListener('click', () => {
                demoIndex = (demoIndex + 1) % demoSlides.length;
                renderDemoSlide();
            });

            // 4. Scroll Reveal via IntersectionObserver
            const revealEls = document.querySelectorAll('.reveal-on-scroll');
            if (!prefersReducedMotion && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealEls.forEach((el) => observer.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }
        });
    </script>
</body>
</html>
