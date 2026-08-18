<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Yuda Hernawan — SAP Business One Technical Consultant. SAP SDK, Service Layer, RICEF development, SAP HANA, Crystal Reports. Let's build your business with clean, reliable SAP solutions.">
    <meta name="author" content="Yuda Hernawan">
    <meta name="theme-color" content="#024FA1">
    <title>Yuda Hernawan — SAP Technical Consultant</title>

    <!-- Open Graph -->
    <meta property="og:title" content="Yuda Hernawan — SAP Technical Consultant">
    <meta property="og:description"
        content="Result-oriented SAP Business One Technical Consultant. Expert in SAP SDK, Service Layer, RICEF development and system integration.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yuda-hernawan.vercel.app">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Prevent theme flash: apply stored/system theme before first paint --}}
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('theme');
                var theme = saved || 'system';
                if (theme === 'system') {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.classList.remove('light', 'dark');
                document.documentElement.classList.add(theme);
            } catch (e) {}
        })();
    </script>
</head>

<body class="relative overflow-x-hidden text-slate-800 dark:text-slate-100">

    {{-- Scroll progress bar --}}
    <div class="scroll-progress"></div>

    {{-- Cursor spotlight --}}
    <div class="spotlight" aria-hidden="true"></div>

    {{-- Background layers --}}
    <div class="mica-backdrop" aria-hidden="true">
        <div class="mica-blob mica-blob--one"></div>
        <div class="mica-blob mica-blob--two"></div>
        <div class="mica-blob mica-blob--three"></div>
    </div>
    <div class="grid-overlay" aria-hidden="true"></div>
    {{-- Particle network canvas — disabled (caused screen jitter).
         To restore: uncomment the line below.
         <canvas id="particles" aria-hidden="true"></canvas> --}}

    {{-- ── NAVBAR ────────────────────────────────────── --}}
    <header data-nav class="nav-float w-[calc(100%-2rem)]">
        <nav class="acrylic flex items-center justify-between rounded-[10px] px-4 py-3 sm:px-6"
            aria-label="Main navigation">
            <a href="#home" class="group flex items-center gap-3">
                <span
                    class="grid h-10 w-10 place-items-center rounded-[10px] bg-gradient-to-br from-bayside-500 to-bayside-700 font-display text-base font-bold text-white shadow-lg shadow-bayside-600/30 transition-transform duration-300 group-hover:scale-110">
                    YH
                </span>
                <span class="hidden sm:block">
                    <span class="block font-display text-sm font-semibold tracking-tight">Yuda Hernawan</span>
                    <span class="block text-[11px] text-bayside-500 dark:text-bayside-300">SAP Technical
                        Consultant</span>
                </span>
            </a>

            <ul class="hidden items-center gap-1 md:flex">
                @foreach ([['#home', 'Home'], ['#about', 'About'], ['#skills', 'Skills'], ['#experience', 'Experience'], ['#contact', 'Contact']] as [$href, $label])
                    <li>
                        <a href="{{ $href }}"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-all duration-300 hover:bg-bayside-500/10 hover:text-bayside-600 dark:text-slate-300 dark:hover:text-bayside-300">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="flex items-center gap-3">
                <a href="https://www.linkedin.com/in/yuda-hernawan-902ba1240" target="_blank" rel="noopener"
                    class="hidden items-center gap-2 rounded-lg border border-bayside-500/25 px-4 py-2 text-sm font-medium text-bayside-600 transition-all duration-300 hover:border-bayside-500/60 hover:bg-bayside-500/10 dark:text-bayside-300 sm:inline-flex">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                    LinkedIn
                </a>

                {{-- Windows 11 style theme switch --}}
                <button data-theme-toggle aria-label="Toggle dark mode" class="theme-switch"
                    title="Toggle light / dark">
                    <span class="switch-icons">
                        <span>☀️</span>
                        <span>🌙</span>
                    </span>
                </button>
            </div>
        </nav>
    </header>

    {{-- ── HERO ──────────────────────────────────────── --}}
    <main>
        <section id="home" class="relative flex min-h-[92vh] items-center pt-24">
            <div class="mx-auto grid w-full max-w-7xl items-center gap-12 px-6 lg:grid-cols-2 lg:gap-8">

                {{-- Hero text --}}
                <div class="relative z-10">
                    <div data-reveal
                        class="mb-5 inline-flex items-center gap-2 rounded-full border border-bayside-400/30 bg-bayside-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-bayside-600 dark:border-bayside-400/20 dark:bg-bayside-500/10 dark:text-bayside-300">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-bayside-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-bayside-500"></span>
                        </span>
                        Available for SAP Projects
                    </div>

                    <h1 data-reveal
                        class="font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl xl:text-6xl">
                        <span class="block text-slate-900 dark:text-white">I engineer SAP solutions</span>
                        <span class="text-gradient-bayside block">that move your business.</span>
                    </h1>

                    <p data-reveal class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                        <span
                            data-typing='["SAP Business One Technical Consultant","SAP B1 SDK & Service Layer Expert","RICEF Development Specialist","System Integration Architect","Crystal Reports Developer"]'
                            class="font-semibold text-bayside-600 dark:text-bayside-300"></span>
                    </p>

                    <p data-reveal class="mt-4 max-w-xl text-base leading-relaxed text-slate-600 dark:text-slate-400">
                        Result-oriented consultant with deep expertise in SAP Business One implementation,
                        custom add-ons, and enterprise-grade integrations — building clean, reliable systems
                        your company can grow on.
                    </p>


                    <div data-reveal class="mt-9 flex flex-wrap items-center gap-4">
                        <a href="#contact" class="btn-fluent btn-accent">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Let's Work Together
                        </a>
                        <a href="#experience" class="btn-fluent btn-ghost">
                            View My Experience
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </a>
                    </div>

                    {{-- Quick stats strip --}}
                    <div data-reveal class="mt-12 grid max-w-md grid-cols-3 gap-6">
                        @foreach ([['data' => '4', 'suffix' => '+', 'label' => 'Years Experience'], ['data' => '7', 'suffix' => '+', 'label' => 'Client Projects'], ['data' => '100', 'suffix' => '%', 'label' => 'Commitment']] as $stat)
                            <div class="border-l-2 border-bayside-400/40 pl-4">
                                <div class="stat-value font-display text-2xl font-bold text-slate-900 dark:text-white"
                                    data-count="{{ $stat['data'] }}" data-suffix="{{ $stat['suffix'] }}">0</div>
                                <div
                                    class="mt-1 text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    {{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>


                {{-- Hero visual: Windows 11 code window --}}
                <div data-reveal="zoom" class="relative z-10 mx-auto w-full max-w-lg">
                    <div class="hero-window relative">
                        <div class="window-titlebar">
                            <span class="window-dot window-dot--red"></span>
                            <span class="window-dot window-dot--yellow"></span>
                            <span class="window-dot window-dot--green"></span>
                            <span class="ml-3 text-xs font-medium text-slate-400">sap-solution.ts — Visual Studio
                                Code</span>
                        </div>
                        <div class="space-y-1 p-5 text-[13px] leading-6">
                            <div class="code-line"><span class="text-purple-400">import</span> <span
                                    class="text-sky-300">{ SAPB1ServiceLayer }</span> <span
                                    class="text-purple-400">from</span> <span
                                    class="text-amber-300">'@sap/b1-sdk'</span>;</div>
                            <div class="code-line"><br></div>
                            <div class="code-line"><span class="text-purple-400">class</span> <span
                                    class="text-emerald-300">BusinessSolution</span> {</div>
                            <div class="code-line pl-4"><span class="text-purple-400">constructor</span>() {</div>
                            <div class="code-line pl-8"><span class="text-sky-300">this.service</span> = <span
                                    class="text-purple-400">new</span> <span
                                    class="text-emerald-300">SAPB1ServiceLayer</span>({</div>
                            <div class="code-line pl-12"><span class="text-sky-300">companyDB</span>: <span
                                    class="text-amber-300">'PRODUCTION'</span>,</div>
                            <div class="code-line pl-12"><span class="text-sky-300">isCloud</span>: <span
                                    class="text-purple-400">true</span>,</div>
                            <div class="code-line pl-12"><span class="text-sky-300">authType</span>: <span
                                    class="text-amber-300">'SAML'</span>,</div>
                            <div class="code-line pl-8">});</div>
                            <div class="code-line pl-4">}</div>
                            <div class="code-line"><br></div>
                            <div class="code-line pl-4"><span class="text-sky-300">run</span>() {</div>
                            <div class="code-line pl-8"><span class="text-purple-400">return</span> <span
                                    class="text-emerald-300">this.service</span>.<span
                                    class="text-sky-300">sync</span>(<span
                                    class="text-amber-300">'business-partners'</span>)</div>
                            <div class="code-line pl-8"> .<span class="text-sky-300">then</span>(<span
                                    class="text-purple-400">res</span> => <span
                                    class="text-sky-300">res.log</span>(<span class="text-amber-300">'✓ ERP running
                                    smoothly'</span>));</div>
                            <div class="code-line pl-4">}</div>
                            <div class="code-line">}</div>
                        </div>
                        <div
                            class="pointer-events-none absolute -inset-px rounded-xl bg-gradient-to-br from-bayside-400/20 via-transparent to-bayside-600/30 opacity-60">
                        </div>
                    </div>

                    {{-- Floating badges --}}
                    <div class="animate-float absolute -left-4 top-10 hidden sm:block">
                        <div class="acrylic rounded-xl px-4 py-3 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">✅</span>
                                <div>
                                    <div class="text-xs font-semibold text-slate-800 dark:text-white">SAP B1
                                        Implementations</div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400">5+ client sites</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="animate-float absolute -right-3 bottom-12 hidden sm:block"
                        style="animation-delay: 1.4s">
                        <div class="acrylic rounded-xl px-4 py-3 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">⚙️</span>
                                <div>
                                    <div class="text-xs font-semibold text-slate-800 dark:text-white">Custom Add-ons
                                    </div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400">SDK · DI · Service
                                        Layer</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Scroll indicator --}}
            <a href="#about"
                class="absolute bottom-8 left-1/2 z-10 hidden -translate-x-1/2 flex-col items-center gap-2 text-slate-400 transition-colors hover:text-bayside-500 md:flex"
                aria-label="Scroll down">
                <span class="text-[10px] font-medium uppercase tracking-[0.2em]">Scroll</span>
                <span class="flex h-9 w-6 items-start justify-center rounded-full border-2 border-current p-1">
                    <span class="h-2 w-1 animate-bounce rounded-full bg-current"></span>
                </span>
            </a>
        </section>


        {{-- ── MARQUEE STRIP ─────────────────────────── --}}
        <section class="relative py-10" aria-hidden="true">
            <div class="marquee-mask overflow-hidden">
                <div class="flex w-max animate-marquee items-center gap-10">
                    @php
                        $techs = [
                            'SAP Business One',
                            'SAP SDK',
                            'Service Layer',
                            'DI API',
                            'SAP HANA',
                            'SQL Server',
                            'Crystal Reports',
                            'C#',
                            'VB.NET',
                            'JavaScript',
                            'RICEF Development',
                            'System Integration',
                        ];
                    @endphp
                    @for ($i = 0; $i < 2; $i++)
                        <div class="flex shrink-0 items-center gap-10">
                            @foreach ($techs as $tech)
                                <span
                                    class="flex items-center gap-3 text-sm font-medium text-slate-500 dark:text-slate-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-bayside-400"></span>
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        {{-- ── ABOUT ──────────────────────────────────── --}}
        <section id="about" class="relative py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="grid items-center gap-14 lg:grid-cols-2">

                    {{-- About visual --}}
                    <div data-reveal="left" class="relative mx-auto w-full max-w-md">
                        <div class="relative">
                            <div
                                class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-bayside-400/25 to-bayside-600/25 blur-2xl">
                            </div>
                            <div class="acrylic relative overflow-hidden rounded-3xl p-8">
                                <div
                                    class="mb-6 grid h-24 w-24 place-items-center rounded-2xl bg-gradient-to-br from-bayside-400 to-bayside-700 font-display text-3xl font-bold text-white shadow-xl shadow-bayside-600/30">
                                    YH
                                </div>
                                <h3 class="font-display text-2xl font-bold text-slate-900 dark:text-white">Yuda
                                    Hernawan</h3>
                                <p class="mt-1 text-sm font-medium text-bayside-500 dark:text-bayside-300">Technical
                                    Consultant · SAP Business One</p>
                                <p class="mt-4 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                    B.Sc. Information Technology — Universitas Duta Bangsa Surakarta (2019–2023)
                                </p>
                                <div class="mt-6 flex flex-wrap gap-2">
                                    @foreach (['SAP B1', 'SDK', 'Service Layer', 'C#', 'JavaScript'] as $chip)
                                        <span
                                            class="rounded-full border border-bayside-400/30 bg-bayside-500/10 px-3 py-1 text-xs font-medium text-bayside-600 dark:text-bayside-300">{{ $chip }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- About copy --}}
                    <div>
                        <p data-reveal
                            class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-bayside-500 dark:text-bayside-300">
                            About Me</p>
                        <h2 data-reveal
                            class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                            A consultant who treats your business<br class="hidden sm:block">
                            like <span class="text-gradient-bayside">his own.</span>
                        </h2>
                        <div data-reveal
                            class="mt-6 space-y-4 text-[15px] leading-relaxed text-slate-600 dark:text-slate-400">
                            <p>
                                Result-oriented <strong class="font-semibold text-slate-800 dark:text-slate-200">SAP
                                    Technical Consultant</strong> with extensive
                                experience in SAP Business One implementation and RICEF development. I combine deep
                                technical skill with a business-first mindset — every solution I build is designed to
                                make your operations cleaner, your reporting sharper, and your team more productive.
                            </p>
                            <p>
                                Expert in the SAP Business One SDK, DI/UI API, and Service Layer, I deliver customized
                                business solutions backed by strong database management across <strong
                                    class="font-semibold text-slate-800 dark:text-slate-200">SAP HANA</strong>
                                and <strong class="font-semibold text-slate-800 dark:text-slate-200">Microsoft SQL
                                    Server</strong>, and professional reporting with Crystal Reports.
                            </p>
                            <p>
                                With a proven track record of delivering comprehensive technical documentation and
                                successful project-based solutions, I help companies move from manual chaos to a
                                clean, automated, data-driven workflow.
                            </p>
                        </div>

                        <div data-reveal class="mt-8 grid gap-4 sm:grid-cols-2">
                            @foreach ([['🎯', 'Business-First', 'Solutions aligned with real operational goals'], ['🧹', 'Clean Workflow', 'Documented, maintainable, repeatable processes'], ['📊', 'Data Driven', 'Sharp reporting for confident decisions'], ['🤝', 'Team Enabler', 'Knowledge transfer so your team owns the system']] as [$icon, $title, $desc])
                                <div
                                    class="flex items-start gap-3 rounded-2xl border border-slate-200/70 bg-white/40 p-4 transition-all duration-300 hover:-translate-y-1 hover:border-bayside-400/40 hover:shadow-lg hover:shadow-bayside-500/10 dark:border-slate-700/50 dark:bg-white/5">
                                    <span class="text-xl">{{ $icon }}</span>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900 dark:text-white">
                                            {{ $title }}</div>
                                        <div class="mt-0.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                            {{ $desc }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- ── SKILLS ─────────────────────────────────── --}}
        <section id="skills" data-skillbars class="relative py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="mx-auto mb-14 max-w-2xl text-center">
                    <p data-reveal
                        class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-bayside-500 dark:text-bayside-300">
                        Technical Arsenal</p>
                    <h2 data-reveal
                        class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                        Skills that keep your <span class="text-gradient-bayside">business in motion</span>
                    </h2>
                    <p data-reveal class="mt-4 text-[15px] leading-relaxed text-slate-600 dark:text-slate-400">
                        From core SAP Business One to deep integration engineering — a complete toolkit for
                        modern, reliable enterprise systems.
                    </p>
                </div>

                <div class="grid items-center gap-14 lg:grid-cols-2">
                    {{-- Orbital skill animator --}}
                    <div data-reveal="zoom" class="mx-auto">
                        <div class="skill-orbit-stage h-[360px] w-[360px]">
                            {{-- rings --}}
                            <div class="orbit-ring" style="width:340px;height:340px;"></div>
                            <div class="orbit-ring" style="width:250px;height:250px;"></div>
                            {{-- core --}}
                            <div
                                class="relative z-10 grid h-28 w-28 place-items-center rounded-3xl bg-gradient-to-br from-bayside-500 via-bayside-600 to-bayside-800 shadow-2xl shadow-bayside-600/40">
                                <div class="text-center">
                                    <div class="text-[10px] font-semibold uppercase tracking-widest text-white/70">SAP
                                    </div>
                                    <div class="font-display text-lg font-bold text-white">B1</div>
                                </div>
                                <div class="absolute inset-0 rounded-3xl border border-white/20"></div>
                            </div>
                            {{-- orbit badges --}}
                            @php
                                $orbits = [
                                    // icon, label, animation class, position
                                    ['💾', 'SDK', 'animate-orbit', ''],
                                    ['🔗', 'Service Layer', 'animate-orbit-reverse', ''],
                                    ['🗄️', 'SAP HANA', 'animate-orbit', 'animation-delay: -4s'],
                                    ['📊', 'Crystal Reports', 'animate-orbit-reverse', 'animation-delay: -6s'],
                                    ['⚙️', 'DI API', 'animate-orbit', 'animation-delay: -8s'],
                                    ['🌐', 'Integration', 'animate-orbit-reverse', 'animation-delay: -10s'],
                                ];
                            @endphp
                            @foreach ($orbits as [$icon, $label, $anim, $delay])
                                <div class="orbit-badge {{ $anim }}" style="{{ $delay }}"
                                    title="{{ $label }}">
                                    <span>{{ $icon }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Skill bars --}}
                    <div class="space-y-6">
                        @php
                            $skills = [
                                ['SAP Business One Implementation', 98],
                                ['SAP B1 SDK · DI / UI API', 95],
                                ['Service Layer (OData / REST)', 93],
                                ['RICEF Development', 92],
                                ['SQL · SAP HANA & MS SQL Server', 94],
                                ['Crystal Reports', 96],
                                ['C# / VB.NET / JavaScript', 90],
                                ['System Integration & Add-ons', 91],
                            ];
                        @endphp
                        @foreach ($skills as [$name, $level])
                            <div data-reveal>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span
                                        class="font-medium text-slate-700 dark:text-slate-200">{{ $name }}</span>
                                    <span
                                        class="font-semibold text-bayside-600 dark:text-bayside-300">{{ $level }}%</span>
                                </div>
                                <div class="skill-bar-track">
                                    <div class="skill-bar-fill" data-width="{{ $level }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>


        {{-- ── EXPERIENCE ─────────────────────────────── --}}
        <section id="experience" class="relative py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="mx-auto mb-14 max-w-2xl text-center">
                    <p data-reveal
                        class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-bayside-500 dark:text-bayside-300">
                        Professional Journey</p>
                    <h2 data-reveal
                        class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                        Proven delivery, <span class="text-gradient-bayside">project after project</span>
                    </h2>
                    <p data-reveal class="mt-4 text-[15px] leading-relaxed text-slate-600 dark:text-slate-400">
                        A track record of successful SAP Business One implementations across manufacturing,
                        food, mining, and chemical industries.
                    </p>
                </div>

                <div class="relative mx-auto max-w-3xl">
                    <div class="timeline-line" aria-hidden="true"></div>

                    @php
                        $experiences = [
                            [
                                'company' => 'Halmahera Sukses Minereal',
                                'role' => 'SBO Technical Consultant',
                                'period' => 'May 2026 – Jul 2026',
                                'tags' => ['Nickel Costing Add-on', 'Intercompany', 'FMS', 'SAP Reports'],
                                'points' => [
                                    'Engineered "Nickel Costing" add-on and optimized complex SQL queries for SAP reports.',
                                    'Spearheaded Intercompany product implementation and rigorous system testing.',
                                    'Resolved critical bugs in Form Management System (FMS) and custom add-ons across five client entities.',
                                ],
                            ],
                            [
                                'company' => 'Bali Agung Waters',
                                'role' => 'SBO Technical Consultant',
                                'period' => 'Oct 2025 – Dec 2025',
                                'tags' => ['Mendix Integration', 'Service Layer', 'Technical Docs'],
                                'points' => [
                                    'Developed a robust integration add-on connecting Mendix with SAP Business One.',
                                    'Architected technical documentation and managed Service Layer configurations for seamless client-side operation.',
                                ],
                            ],
                            [
                                'company' => 'Satyamitra Kemas Lestari',
                                'role' => 'SBO Technical Consultant',
                                'period' => 'Sep 2025',
                                'tags' => ['Re-Implementation', 'Cloud SAP', 'Analytics'],
                                'points' => [
                                    'Executed full-scale installation and maintenance of SAP Business One clients across factory-wide workstations.',
                                    'Ensured 100% connectivity for client hardware to the centralized Cloud SAP system.',
                                ],
                            ],
                            [
                                'company' => 'Evonik Sumi Asih',
                                'role' => 'SBO Technical Consultant',
                                'period' => 'Mar 2025 – Sep 2025',
                                'tags' => ['GRPO Services', 'Cost Rollup', 'BOM Versioning', 'Bea Cukai'],
                                'points' => [
                                    'Developed advanced add-ons including GRPO Services, Production Standard Cost Rollup Revaluation, and Bea Cukai Reporting.',
                                    'Implemented Bill of Material (BOM) Versioning and designed custom SAP forms and Crystal Reports.',
                                ],
                            ],
                        [
                            'company' => 'Nayue Biotech Indonesia',
                            'role' => 'SBO Technical Consultant',
                            'period' => 'Oct 2024 – Mar 2025',
                            'tags' => ['Blueprint', 'BOM Versioning', 'Custom Forms'],
                            'points' => [
                                'Deployed SAP Business One based on blueprint requirements, focusing on Bill of Material Versioning.',
                                'Produced comprehensive technical documentation and customized system forms to enhance user workflow.',
                            ],
                        ],
                        [
                            'company' => 'Kartika Food Industry',
                            'role' => 'SBO Technical Consultant',
                            'period' => 'May 2024 – Dec 2024',
                            'tags' => ['iVend', 'Marketplace', 'Web Add-ons'],
                            'points' => [
                                'Programmed custom add-ons for SAP and Web to integrate iVend with SAP Business One.',
                                'Facilitated knowledge transfer sessions for client teams and optimized iVend APIs for production environments.',
                            ],
                        ],
                        [
                            'company' => 'Soltius Indonesia',
                            'role' => 'SBO Technical Consultant',
                            'period' => 'Dec 2023 – Mar 2024',
                            'tags' => ['RICEF', 'Technical Documentation', 'Knowledge Transfer'],
                            'points' => [
                                'Developed RICEF (Reports, Interfaces, Conversions, Enhancements, and Forms) objects to meet complex business requirements.',
                                'Created technical documentation and ensured knowledge transfer to the client team is conducted.',
                            ],
                        ],
                    ];
                    @endphp

                    @foreach ($experiences as $i => $job)
                        <div data-reveal data-reveal-delay="{{ $i * 60 }}"
                            class="relative mb-10 pl-16 last:mb-0">
                            <div class="timeline-dot absolute left-[18px] top-6"></div>
                            <div class="acrylic glow-card rounded-2xl p-6">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">
                                            {{ $job['company'] }}</h3>
                                        <p class="mt-0.5 text-sm font-medium text-bayside-600 dark:text-bayside-300">
                                            {{ $job['role'] }}</p>
                                    </div>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-bayside-400/30 bg-bayside-500/10 px-3 py-1 text-xs font-medium text-bayside-600 dark:text-bayside-300">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $job['period'] }}
                                    </span>
                                </div>
                                <ul class="mt-4 space-y-2">
                                    @foreach ($job['points'] as $point)
                                        <li
                                            class="flex items-start gap-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-bayside-400" fill="none"
                                                stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ $point }}
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($job['tags'] as $tag)
                                        <span
                                            class="rounded-md border border-slate-200/70 bg-slate-50 px-2 py-0.5 text-[11px] font-medium text-slate-500 dark:border-slate-700/60 dark:bg-slate-800/60 dark:text-slate-400">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>


        {{-- ── EDUCATION ──────────────────────────────── --}}
        <section id="education" class="relative py-24">
            <div class="mx-auto max-w-7xl px-6">
                <div class="grid items-center gap-14 lg:grid-cols-2">

                    <div>
                        <p data-reveal
                            class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-bayside-500 dark:text-bayside-300">
                            Education</p>
                        <h2 data-reveal
                            class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                            Built on a solid<br><span class="text-gradient-bayside">academic foundation</span>
                        </h2>
                        <div data-reveal class="mt-8">
                            <div class="acrylic glow-card rounded-2xl p-6">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-bayside-400 to-bayside-700 text-lg font-bold text-white shadow-lg shadow-bayside-600/25">
                                        <span>🎓</span>
                                    </div>
                                    <div>
                                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">
                                            Universitas Duta Bangsa Surakarta</h3>
                                        <p class="mt-1 text-sm font-medium text-bayside-600 dark:text-bayside-300">
                                            Bachelor's Degree — Information Technology</p>
                                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                            Focused on software engineering fundamentals, database systems, and
                                            enterprise application development — the technical base behind every
                                            production-grade SAP solution I deliver.
                                        </p>
                                        <div
                                            class="mt-4 inline-flex items-center gap-2 rounded-full border border-bayside-400/30 bg-bayside-500/10 px-3 py-1 text-xs font-medium text-bayside-600 dark:text-bayside-300">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            2019 – 2023
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Certification / value props --}}
                    <div data-reveal="right" class="grid gap-4 sm:grid-cols-2">
                        @foreach ([['🔧', 'SAP B1 SDK & Add-ons', 'Custom business logic engineered to your process'], ['🔄', 'System Integration', 'iVend, Mendix, marketplace & legacy systems'], ['📈', 'Cost & Production', 'Cost rollups, BOM versioning, GRPO services'], ['🧾', 'Compliance Reporting', 'Bea Cukai & customs-ready Crystal Reports']] as [$icon, $title, $desc])
                            <div class="acrylic glow-card rounded-2xl p-5">
                                <span
                                    class="mb-3 grid h-11 w-11 place-items-center rounded-xl bg-bayside-500/10 text-xl">{{ $icon }}</span>
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $title }}
                                </h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                    {{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>


        {{-- ── CONTACT / CTA ──────────────────────────── --}}
        <section id="contact" class="relative py-28">
            <div class="mx-auto max-w-5xl px-6">
                <div data-reveal="zoom" class="acrylic relative overflow-hidden rounded-3xl p-10 text-center sm:p-14">
                    {{-- decorative glow --}}
                    <div
                        class="pointer-events-none absolute -top-24 left-1/2 h-64 w-96 -translate-x-1/2 rounded-full bg-bayside-500/20 blur-3xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-24 right-0 h-48 w-72 rounded-full bg-bayside-400/15 blur-3xl">
                    </div>

                    <div class="relative">
                        <div
                            class="mx-auto mb-6 grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-bayside-400 to-bayside-700 text-2xl shadow-xl shadow-bayside-600/30">
                            🚀
                        </div>
                        <h2 data-reveal
                            class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                            Let's build your next<br class="hidden sm:block">
                            <span class="text-gradient-bayside">SAP success story</span>
                        </h2>
                        <p data-reveal
                            class="mx-auto mt-5 max-w-2xl text-[15px] leading-relaxed text-slate-600 dark:text-slate-400">
                            Whether you need a full SAP Business One implementation, custom add-ons, integrations,
                            or reporting that finally makes sense — let's talk about how I can help your company
                            run cleaner and grow faster.
                        </p>

                        <div data-reveal class="mt-9 flex flex-wrap items-center justify-center gap-4">
                            <a href="https://www.linkedin.com/in/yuda-hernawan-902ba1240" target="_blank"
                                rel="noopener" class="btn-fluent btn-accent">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                </svg>
                                Connect on LinkedIn
                            </a>
                            <a href="mailto:yuda.hernawan@example.com" class="btn-fluent btn-ghost">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Email Me
                            </a>
                        </div>

                        <div data-reveal
                            class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-slate-500 dark:text-slate-400">
                            <span class="flex items-center gap-2">
                                <span class="grid h-8 w-8 place-items-center rounded-lg bg-bayside-500/10">📍</span>
                                Indonesia · Working Worldwide
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="grid h-8 w-8 place-items-center rounded-lg bg-bayside-500/10">💼</span>
                                Open to SAP B1 Projects
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


    {{-- ── FOOTER ────────────────────────────────────── --}}
    <footer class="relative border-t border-slate-200/60 py-10 dark:border-slate-800/60">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 sm:flex-row">
            <div class="flex items-center gap-3">
                <span
                    class="grid h-9 w-9 place-items-center rounded-lg bg-gradient-to-br from-bayside-500 to-bayside-700 font-display text-xs font-bold text-white">YH</span>
                <div>
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">Yuda Hernawan</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">SAP Business One Technical Consultant</p>
                </div>
            </div>

            <nav class="flex items-center gap-6 text-sm text-slate-500 dark:text-slate-400" aria-label="Footer">
                @foreach ([['#home', 'Home'], ['#about', 'About'], ['#skills', 'Skills'], ['#experience', 'Experience'], ['#contact', 'Contact']] as [$href, $label])
                    <a href="{{ $href }}"
                        class="transition-colors hover:text-bayside-500">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-4">
                <a href="https://www.linkedin.com/in/yuda-hernawan-902ba1240" target="_blank" rel="noopener"
                    aria-label="LinkedIn"
                    class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200/70 text-slate-500 transition-all duration-300 hover:-translate-y-0.5 hover:border-bayside-400/50 hover:text-bayside-500 dark:border-slate-700/60 dark:text-slate-400">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                </a>
                <span class="text-xs text-slate-400 dark:text-slate-500">© {{ date('Y') }} Yuda Hernawan</span>
            </div>
        </div>
    </footer>

</body>

</html>
