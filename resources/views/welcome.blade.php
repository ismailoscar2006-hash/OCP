<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AirSafi — Surveillance de la qualité de l’air à Safi. Plateforme de monitoring environnemental, alertes, cartographie et prévention pour la population et les acteurs industriels.">
    <title>AirSafi — Surveillance de la qualité de l’air à Safi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800|syne:600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="airsafi-shell text-slate-100">
    <canvas id="air-canvas" class="pointer-events-none fixed inset-0 z-0 h-full w-full opacity-[0.85]"></canvas>

    <div class="pointer-events-none fixed inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/70 via-transparent to-slate-950"></div>
    </div>

    <x-airsafi-navbar show-discover-links />

    <main>
        {{-- HERO — plein écran --}}
        <section class="relative z-10 flex min-h-screen flex-col justify-center scroll-mt-32 pt-32 pb-16 sm:scroll-mt-36 sm:pt-36 sm:pb-20 lg:scroll-mt-28 lg:pt-32" aria-labelledby="landing-hero-title">
            <div class="pointer-events-none absolute inset-0 -z-10 landing-hero-mesh"></div>
            <div class="pointer-events-none absolute inset-0 -z-10 landing-particle-layer opacity-70 mix-blend-screen"></div>
            <div class="page-shell flex flex-1 flex-col justify-center">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="animate-fade-up mb-5 inline-flex items-center gap-2 rounded-full border border-sky-500/20 bg-sky-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-sky-200/90">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-400"></span>
                        Qualité de l’air &amp; environnement
                    </p>
                    <h1 id="landing-hero-title" class="animate-fade-up font-display text-[clamp(1.75rem,4.8vw,3.35rem)] font-extrabold leading-[1.12] tracking-tight text-white [animation-delay:60ms]">
                        Surveillance de la Qualité de l’Air à Safi
                    </h1>
                    <p class="animate-fade-up mx-auto mt-5 max-w-2xl text-lg font-medium text-teal-100/90 sm:text-xl [animation-delay:120ms]">
                        Plateforme intelligente de monitoring environnemental
                    </p>
                    <p class="animate-fade-up mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-400 sm:text-lg [animation-delay:180ms]">
                        Une interface professionnelle pour suivre les indicateurs, comprendre les scénarios de risque (S1–S4) et renforcer la <strong class="font-semibold text-slate-200">prévention</strong> autour des zones sensibles, dont le périmètre industriel.
                    </p>
                    <div class="animate-fade-up mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row sm:gap-5 [animation-delay:200ms]">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-landing-primary min-w-[200px]">Commencer</a>
                            <a href="{{ route('dashboard') }}" class="btn-landing-secondary min-w-[200px]">Voir le dashboard</a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-landing-primary min-w-[200px]">Commencer</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-landing-primary min-w-[200px]">Commencer</a>
                            @endif
                            <a href="{{ route('dashboard') }}" class="btn-landing-secondary min-w-[200px]">Voir le dashboard</a>
                        @endauth
                    </div>
                    <p class="animate-fade-up mt-10 text-xs text-slate-500 [animation-delay:260ms]">
                        Données indicatives — suivez toujours les consignes officielles des autorités compétentes.
                    </p>
                </div>
            </div>
            <div class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 md:block" aria-hidden="true">
                <a href="#apropos" class="flex flex-col items-center gap-1 text-slate-500 transition hover:text-teal-300">
                    <span class="text-[10px] font-semibold uppercase tracking-widest">Découvrir</span>
                    <svg class="h-5 w-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </a>
            </div>
        </section>

        <div class="relative z-10 space-y-20 pb-24 pt-8 sm:space-y-28 sm:pb-32 sm:pt-12">
            {{-- SECTION 2 — À propos --}}
            <section id="apropos" class="page-shell scroll-mt-32 sm:scroll-mt-36 lg:scroll-mt-28">
                <div class="animate-on-scroll mx-auto max-w-3xl text-center">
                    <p class="landing-section-label mx-auto">À propos</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Un système au service de l’air et de la population</h2>
                    <p class="mt-5 text-lg leading-relaxed text-slate-400">
                        AirSafi centralise la <strong class="text-slate-200">surveillance de la qualité de l’air</strong>, l’analyse des <strong class="text-slate-200">émissions industrielles</strong> et la visualisation des zones de vigilance, afin d’éclairer la <strong class="text-slate-200">protection de la population</strong> et le pilotage opérationnel en zone Safi et périphérie OCP.
                    </p>
                </div>
                <div class="animate-on-scroll mt-12 grid gap-5 sm:grid-cols-3">
                    <article class="landing-card text-center">
                        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-sky-500/15 ring-1 ring-sky-400/25">
                            <svg class="h-6 w-6 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Surveillance de l’air</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Indicateurs et évolutions pour suivre la qualité atmosphérique sur le territoire.</p>
                    </article>
                    <article class="landing-card text-center">
                        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/15 ring-1 ring-emerald-400/25">
                            <svg class="h-6 w-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Émissions industrielles</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Contexte des mesures pour mieux comprendre les pics et les situations atypiques.</p>
                    </article>
                    <article class="landing-card text-center">
                        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-500/15 ring-1 ring-teal-400/25">
                            <svg class="h-6 w-6 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Protection de la population</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Information et prévention pour limiter l’exposition lors des épisodes sensibles.</p>
                    </article>
                </div>
            </section>

            {{-- SECTION 3 — Risques --}}
            <section id="risques" class="page-shell scroll-mt-32 sm:scroll-mt-36 lg:scroll-mt-28">
                <div class="animate-on-scroll max-w-3xl">
                    <p class="landing-section-label border-amber-500/25 bg-amber-500/10 text-amber-100/90">Risques</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Pourquoi surveiller l’atmosphère ?</h2>
                    <p class="mt-4 text-lg text-slate-400">La pollution atmosphérique, les conditions météorologiques et la proximité d’activités industrielles peuvent influencer la qualité de l’air perçue au quotidien.</p>
                </div>
                <div class="animate-on-scroll mt-10 grid gap-6 lg:grid-cols-3">
                    <article class="glass-card card-glow rounded-2xl border border-white/10 p-6 sm:p-8">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-500/15 ring-1 ring-white/10" aria-hidden="true">
                            <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-white">Pollution atmosphérique</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">Les polluants peuvent varier dans le temps : une surveillance continue aide à repérer les phases de dégradation et à contextualiser les mesures.</p>
                    </article>
                    <article class="glass-card card-glow rounded-2xl border border-white/10 p-6 sm:p-8">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-rose-500/15 ring-1 ring-rose-400/20" aria-hidden="true">
                            <svg class="h-6 w-6 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-white">Impact sur la santé</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">Les personnes sensibles (enfants, seniors, pathologies respiratoires) sont particulièrement exposées lors des épisodes — l’information participe à la vigilance.</p>
                    </article>
                    <article class="glass-card card-glow rounded-2xl border border-white/10 p-6 sm:p-8">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-sky-500/15 ring-1 ring-sky-400/20" aria-hidden="true">
                            <svg class="h-6 w-6 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-white">Conditions météorologiques</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">Vent, pression et dispersion jouent un rôle clé : le système intègre ces signaux pour éclairer les scénarios de décision.</p>
                    </article>
                </div>
            </section>

            {{-- SECTION 4 — Prévention --}}
            <section id="prevention" class="page-shell scroll-mt-32 sm:scroll-mt-36 lg:scroll-mt-28">
                <div class="animate-on-scroll mx-auto max-w-3xl text-center">
                    <p class="landing-section-label mx-auto border-emerald-400/30 bg-emerald-500/10 text-emerald-100/95">Prévention</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Réduire les risques au quotidien</h2>
                    <p class="mt-4 text-lg text-slate-400">Quelques réflexes simples, complémentaires des consignes des autorités, pour limiter l’exposition lors des alertes ou épisodes dégradés.</p>
                </div>
                <ul class="animate-on-scroll mt-12 grid gap-4 sm:grid-cols-2 lg:max-w-5xl lg:mx-auto">
                    <li class="flex gap-4 rounded-2xl border border-emerald-500/20 bg-gradient-to-br from-emerald-950/40 to-slate-950/80 p-5 ring-1 ring-emerald-500/10">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-300" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </span>
                        <div>
                            <p class="font-display font-semibold text-white">Éviter les zones industrielles en cas d’alerte</p>
                            <p class="mt-1 text-sm text-slate-400">Limitez le temps passé à proximité des sites lorsque le niveau de vigilance est élevé.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 rounded-2xl border border-sky-500/20 bg-gradient-to-br from-sky-950/35 to-slate-950/80 p-5 ring-1 ring-sky-500/10">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-500/20 text-sky-300" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </span>
                        <div>
                            <p class="font-display font-semibold text-white">Suivre les alertes en temps réel</p>
                            <p class="mt-1 text-sm text-slate-400">Consultez le tableau de bord et les notifications pour adapter vos déplacements.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 rounded-2xl border border-teal-500/20 bg-gradient-to-br from-teal-950/35 to-slate-950/80 p-5 ring-1 ring-teal-500/10">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/20 text-teal-300" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </span>
                        <div>
                            <p class="font-display font-semibold text-white">Réduire l’exposition extérieure</p>
                            <p class="mt-1 text-sm text-slate-400">Privilégiez les activités indoor lors des pics signalés, surtout pour les publics fragiles.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 rounded-2xl border border-blue-500/20 bg-gradient-to-br from-blue-950/35 to-slate-950/80 p-5 ring-1 ring-blue-500/10">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-blue-300" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <div>
                            <p class="font-display font-semibold text-white">Respecter les consignes des autorités</p>
                            <p class="mt-1 text-sm text-slate-400">La plateforme informe ; les décisions sanitaires et d’urbanisme relèvent des pouvoirs publics.</p>
                        </div>
                    </li>
                </ul>
            </section>

            {{-- SECTION 5 — Fonctionnalités --}}
            <section id="fonctionnalites" class="page-shell scroll-mt-32 sm:scroll-mt-36 lg:scroll-mt-28">
                <div class="animate-on-scroll max-w-3xl">
                    <p class="landing-section-label">Fonctionnalités</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Une plateforme complète</h2>
                    <p class="mt-4 text-lg text-slate-400">Des modules cohérents pour observer, analyser et documenter — sans complexifier le quotidien des équipes.</p>
                </div>
                <div class="animate-on-scroll mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="feature-card group rounded-2xl border border-white/10 bg-white/[0.04] p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500/25 to-sky-500/20 ring-1 ring-white/10">
                            <svg class="h-6 w-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Monitoring en temps réel</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Mesures, état des stations et indicateurs actualisés pour une lecture immédiate.</p>
                    </article>
                    <article class="feature-card group rounded-2xl border border-white/10 bg-white/[0.04] p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500/25 to-sky-500/20 ring-1 ring-white/10">
                            <svg class="h-6 w-6 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Analyse des données</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Graphiques et synthèses pour comparer les périodes et comprendre les tendances.</p>
                    </article>
                    <article class="feature-card group rounded-2xl border border-white/10 bg-white/[0.04] p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500/25 to-sky-500/20 ring-1 ring-white/10">
                            <svg class="h-6 w-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Alertes automatiques</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Scénarios S1–S4 et notifications pour ne pas manquer les phases critiques.</p>
                    </article>
                    <article class="feature-card group rounded-2xl border border-white/10 bg-white/[0.04] p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500/25 to-sky-500/20 ring-1 ring-white/10">
                            <svg class="h-6 w-6 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">Cartographie dynamique</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Vue cartographique des zones et stations pour situer l’information géographiquement.</p>
                    </article>
                </div>
            </section>

            {{-- SECTION 6 — CTA --}}
            <section id="acces" class="page-shell scroll-mt-32 sm:scroll-mt-36 lg:scroll-mt-28">
                <div class="animate-on-scroll glass-card card-glow relative overflow-hidden rounded-3xl border border-white/10 px-6 py-12 text-center sm:px-12 sm:py-16">
                    <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-emerald-500/15 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-sky-500/15 blur-3xl"></div>
                    <h2 class="relative font-display text-2xl font-bold text-white sm:text-3xl">Accéder au système AirSafi</h2>
                    <p class="relative mx-auto mt-3 max-w-xl text-slate-400">Connectez-vous pour le tableau de bord, la carte, les rapports et le suivi des alertes.</p>
                    <div class="relative mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row sm:gap-5">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-landing-primary min-w-[200px]">Accéder au système</a>
                            <a href="{{ route('reports.index') }}" class="btn-landing-secondary min-w-[200px]">Rapports</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-landing-primary min-w-[200px]">Accéder au système</a>
                            <a href="{{ route('login') }}" class="btn-landing-secondary min-w-[200px]">Se connecter</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-secondary min-w-[200px] border-slate-500/50 px-6 py-3 text-sm font-semibold">Créer un compte</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </section>

            <footer class="page-shell border-t border-white/10 pt-12 text-center">
                <p class="text-sm text-slate-500">&copy; {{ date('Y') }} AirSafi — Surveillance de la qualité de l’air, Safi &amp; zone OCP.</p>
                <p class="mt-2 text-xs text-slate-600">Plateforme d’aide à la décision — ne se substitue pas aux dispositifs réglementaires en vigueur.</p>
            </footer>
        </div>
    </main>
</body>
</html>
