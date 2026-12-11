<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import { toUrl } from '@/lib/utils';
    import { dashboard, home, login, register } from '@/routes';

    type ContextMode = 'regular' | 'difficult';

    interface SubjectScore {
        name: string;
        score: string;
        pct: number;
    }

    interface StudentModeData {
        polygonPoints: string;
        dots: { cx: number; cy: number }[];
        values: {
            comprehension: string;
            methode: string;
            regularite: string;
            raisonnement: string;
            expression: string;
        };
        average: string;
        subjects: SubjectScore[];
        noteTitle: string;
        noteTag: string;
        noteText: string;
    }

    const STUDENT_MODES: Record<ContextMode, StudentModeData> = {
        regular: {
            polygonPoints:
                '165,57.8 230.6,114.7 208.2,195.5 121.7,195.5 91.5,112.1',
            dots: [
                { cx: 165, cy: 57.8 },
                { cx: 230.6, cy: 114.7 },
                { cx: 208.2, cy: 195.5 },
                { cx: 121.7, cy: 195.5 },
                { cx: 91.5, cy: 112.1 },
            ],
            values: {
                comprehension: '85 / 100',
                methode: '75 / 100',
                regularite: '80 / 100',
                raisonnement: '80 / 100',
                expression: '84 / 100',
            },
            average: '14,6 / 20',
            subjects: [
                { name: 'Mathématiques', score: '15,0', pct: 75 },
                { name: 'Français', score: '15,5', pct: 78 },
                { name: 'Physique-Chimie', score: '12,5', pct: 63 },
                { name: 'Histoire-Géographie', score: '14,0', pct: 70 },
                { name: 'Anglais', score: '16,0', pct: 80 },
            ],
            noteTitle: 'Observation pédagogique',
            noteTag: 'Rythme régulier',
            noteText:
                "Compréhension et expression solides sur l'ensemble des disciplines. Poursuivre le travail de justification étape par étape en mathématiques.",
        },
        difficult: {
            polygonPoints:
                '165,62.4 220.1,118.1 198.0,181.4 127.1,188.1 95.0,113.3',
            dots: [
                { cx: 165, cy: 62.4 },
                { cx: 220.1, cy: 118.1 },
                { cx: 198.0, cy: 181.4 },
                { cx: 127.1, cy: 188.1 },
                { cx: 95.0, cy: 113.3 },
            ],
            values: {
                comprehension: '80 / 100',
                methode: '63 / 100',
                regularite: '61 / 100',
                raisonnement: '70 / 100',
                expression: '80 / 100',
            },
            average: '12,4 / 20',
            subjects: [
                { name: 'Mathématiques', score: '12,5', pct: 63 },
                { name: 'Français', score: '13,5', pct: 68 },
                { name: 'Physique-Chimie', score: '10,5', pct: 53 },
                { name: 'Histoire-Géographie', score: '12,0', pct: 60 },
                { name: 'Anglais', score: '13,5', pct: 68 },
            ],
            noteTitle: 'Période difficile déclarée',
            noteTag: 'Fatigue et évaluations groupées',
            noteText:
                'Baisse temporaire de la régularité et de la méthode liée à quatre contrôles groupés cette semaine. La compréhension de fond reste intacte.',
        },
    };

    const auth = $derived(page.props.auth);
    let contextMode = $state<ContextMode>('regular');
    let mobileMenuOpen = $state(false);

    const currentMode = $derived(STUDENT_MODES[contextMode]);
    const isDifficult = $derived(contextMode === 'difficult');

    function closeMobileMenu() {
        mobileMenuOpen = false;
    }
</script>

<AppHead title="LogiBloom — Suivi pédagogique et piliers cognitifs">
    <meta
        name="description"
        content="LogiBloom relie les résultats scolaires aux cinq piliers cognitifs et au contexte vécu pour accompagner élèves, enseignants et parents."
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin="anonymous"
    />
    <link
        href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600&display=swap"
        rel="stylesheet"
    />
</AppHead>

<div
    class="lb-welcome min-h-screen flex flex-col bg-[#F7F8F9] text-[#181C24] selection:bg-[#E7F5F2] selection:text-[#292673] antialiased"
>
    <!-- ==================== BARRE DE NAVIGATION FIXE (64px) ==================== -->
    <header
        class="sticky top-0 z-40 bg-[#F7F8F9]/95 backdrop-blur-xs border-b hairline"
    >
        <div
            class="max-w-[1280px] mx-auto px-6 lg:px-8 h-16 flex items-center justify-between gap-4"
        >
            <Link
                href={toUrl(home())}
                class="inline-flex items-center gap-3 rounded-[8px] py-1"
                aria-label="LogiBloom — Accueil"
            >
                <AppLogo />
            </Link>

            <!-- Liens d'ancrage discrets au centre -->
            <nav
                class="hidden md:flex items-center gap-8"
                aria-label="Navigation principale"
            >
                <a
                    href="#demarche"
                    class="text-[15px] font-medium text-[#4A5260] hover:text-[#292673] ui-transition"
                >
                    Démarche
                </a>
                <a
                    href="#apercu"
                    class="text-[15px] font-medium text-[#4A5260] hover:text-[#292673] ui-transition"
                >
                    Aperçu élève
                </a>
                <a
                    href="#profils"
                    class="text-[15px] font-medium text-[#4A5260] hover:text-[#292673] ui-transition"
                >
                    Profils
                </a>
            </nav>

            <!-- Actions à droite -->
            <div class="hidden sm:flex items-center gap-5">
                {#if auth.user}
                    <Link
                        href={toUrl(dashboard())}
                        class="px-4 py-2 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                    >
                        Tableau de bord
                    </Link>
                {:else}
                    <Link
                        href={toUrl(login())}
                        class="text-[15px] font-medium text-[#4A5260] hover:text-[#292673] ui-transition"
                    >
                        Connexion
                    </Link>
                    <Link
                        href={toUrl(register())}
                        class="px-4 py-2 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                    >
                        Créer un compte
                    </Link>
                {/if}
            </div>

            <!-- Bouton menu mobile -->
            <button
                type="button"
                onclick={() => (mobileMenuOpen = !mobileMenuOpen)}
                class="sm:hidden p-2 rounded-[8px] text-[#4A5260] hover:text-[#292673] hover:bg-[#F0F2F5] ui-transition"
                aria-expanded={mobileMenuOpen}
                aria-controls="mobile-menu"
                aria-label="Ouvrir le menu"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.5"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 7h16M4 12h16M4 17h16"
                    />
                </svg>
            </button>
        </div>

        <!-- Menu mobile déroulant -->
        {#if mobileMenuOpen}
            <div
                id="mobile-menu"
                class="sm:hidden border-t hairline bg-white px-6 py-4 space-y-3"
            >
                <nav
                    class="flex flex-col space-y-2"
                    aria-label="Navigation mobile"
                >
                    <a
                        href="#demarche"
                        onclick={closeMobileMenu}
                        class="py-1.5 text-[15px] font-medium text-[#4A5260] hover:text-[#292673]"
                    >
                        Démarche
                    </a>
                    <a
                        href="#apercu"
                        onclick={closeMobileMenu}
                        class="py-1.5 text-[15px] font-medium text-[#4A5260] hover:text-[#292673]"
                    >
                        Aperçu élève
                    </a>
                    <a
                        href="#profils"
                        onclick={closeMobileMenu}
                        class="py-1.5 text-[15px] font-medium text-[#4A5260] hover:text-[#292673]"
                    >
                        Profils
                    </a>
                </nav>
                <div class="pt-3 border-t hairline flex items-center gap-3">
                    {#if auth.user}
                        <Link
                            href={toUrl(dashboard())}
                            class="flex-1 text-center py-2 text-[14px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                        >
                            Tableau de bord
                        </Link>
                    {:else}
                        <Link
                            href={toUrl(login())}
                            class="flex-1 text-center py-2 text-[14px] font-medium text-[#292673] bg-[#F7F8F9] hover:bg-[#F0F2F5] border hairline-strong rounded-[8px] ui-transition"
                        >
                            Connexion
                        </Link>
                        <Link
                            href={toUrl(register())}
                            class="flex-1 text-center py-2 text-[14px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                        >
                            Créer un compte
                        </Link>
                    {/if}
                </div>
            </div>
        {/if}
    </header>

    <main class="flex-1">
        <!-- ==================== SECTION HÉRO ASYMÉTRIQUE ==================== -->
        <section
            class="pt-12 pb-16 lg:pt-20 lg:pb-24 px-6 lg:px-8 border-b hairline"
        >
            <div
                class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start"
            >
                <!-- Colonne éditoriale (5 colonnes) -->
                <div class="lg:col-span-5 lg:pt-3">
                    <div
                        class="inline-flex items-center gap-2 text-[13px] font-medium text-[#4A5260] mb-5"
                    >
                        <span class="w-2 h-2 rounded-full bg-[#F7BE49]"></span>
                        <span>Suivi pédagogique libre • Collège et lycée</span>
                    </div>

                    <h1
                        class="text-[32px] sm:text-[40px] font-semibold text-[#292673] tracking-[-0.02em] leading-[1.15]"
                    >
                        Relier chaque résultat scolaire aux cinq piliers
                        cognitifs et au contexte vécu
                    </h1>

                    <p
                        class="mt-5 text-[17px] text-[#4A5260] leading-[1.6]"
                    >
                        LogiBloom accompagne les élèves, les enseignants et les
                        parents dans l'analyse des apprentissages. Une note ne
                        se lit plus seule : elle s'éclaire par les méthodes
                        mobilisées et le rythme personnel de l'élève.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        {#if auth.user}
                            <Link
                                href={toUrl(dashboard())}
                                class="px-5 py-3 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                            >
                                Accéder à mon espace
                            </Link>
                        {:else}
                            <Link
                                href={toUrl(register())}
                                class="px-5 py-3 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                            >
                                Créer un compte
                            </Link>
                        {/if}

                    </div>

                    <dl
                        class="mt-10 pt-6 border-t hairline grid grid-cols-3 gap-4 tabular-nums"
                    >
                        <div>
                            <dt class="text-[13px] text-[#737C8C]">
                                Piliers suivis
                            </dt>
                            <dd
                                class="mt-1 text-[20px] font-semibold text-[#292673]"
                            >
                                5 axes
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[13px] text-[#737C8C]">
                                Profils reliés
                            </dt>
                            <dd
                                class="mt-1 text-[20px] font-semibold text-[#292673]"
                            >
                                3 espaces
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[13px] text-[#737C8C]">
                                Hébergement
                            </dt>
                            <dd
                                class="mt-1 text-[20px] font-semibold text-[#292673]"
                            >
                                RGPD UE
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Colonne Carnet d'étude interactif (7 colonnes) -->
                <div
                    id="apercu"
                    class="lg:col-span-7 bg-white rounded-[16px] border hairline-strong shadow-[0_1px_2px_rgba(24,28,36,0.04),0_8px_24px_rgba(24,28,36,0.06)] overflow-hidden"
                >
                    <!-- En-tête du carnet -->
                    <div
                        class="px-6 py-4 bg-[#F0F2F5]/80 border-b hairline flex flex-wrap items-center justify-between gap-4"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-[8px] bg-[#292673] text-white flex items-center justify-center text-[13px] font-semibold tabular-nums"
                            >
                                CL
                            </div>
                            <div>
                                <div
                                    class="text-[16px] font-semibold text-[#292673]"
                                >
                                    Camille Laurent · 3e B
                                </div>
                                <p class="text-[13px] text-[#4A5260]">
                                    Carnet d'étude hebdomadaire — Trimestre 2
                                </p>
                            </div>
                        </div>

                        <!-- Bascule interactive Rythme régulier / Période difficile déclarée -->
                        <div
                            class="inline-flex p-1 rounded-[8px] bg-[#F0F2F5] border hairline"
                            role="group"
                            aria-label="Sélectionner le contexte de suivi de l'élève"
                        >
                            <button
                                type="button"
                                onclick={() => (contextMode = 'regular')}
                                aria-pressed={contextMode === 'regular'}
                                class="px-3 py-1.5 rounded-[6px] text-[13px] font-medium ui-transition {contextMode ===
                                'regular'
                                    ? 'bg-white text-[#292673] border hairline'
                                    : 'text-[#4A5260] hover:text-[#292673] border border-transparent'}"
                            >
                                Rythme régulier
                            </button>
                            <button
                                type="button"
                                onclick={() => (contextMode = 'difficult')}
                                aria-pressed={contextMode === 'difficult'}
                                class="px-3 py-1.5 rounded-[6px] text-[13px] font-medium ui-transition {contextMode ===
                                'difficult'
                                    ? 'bg-white text-[#292673] border hairline'
                                    : 'text-[#4A5260] hover:text-[#292673] border border-transparent'}"
                            >
                                Période difficile déclarée
                            </button>
                        </div>
                    </div>

                    <!-- Corps du carnet : Radar des 5 piliers + Relevé des matières sur 20 -->
                    <div
                        class="p-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-start"
                    >
                        <!-- Radar SVG des 5 piliers cognitifs -->
                        <div
                            class="md:col-span-6 bg-[#F7F8F9] rounded-[12px] p-4 border hairline"
                        >
                            <div
                                class="flex items-baseline justify-between mb-1"
                            >
                                <h2
                                    class="text-[15px] font-semibold text-[#292673]"
                                >
                                    Cinq piliers cognitifs
                                </h2>
                                <span
                                    class="text-[12px] text-[#737C8C] tabular-nums"
                                >
                                    Indice / 100
                                </span>
                            </div>
                            <p class="text-[13px] text-[#4A5260] mb-3">
                                Comparaison entre le repère initial et la
                                semaine en cours.
                            </p>

                            <div class="w-full max-w-[300px] mx-auto">
                                <svg
                                    viewBox="0 0 330 266"
                                    class="w-full h-auto overflow-visible"
                                    role="img"
                                    aria-label="Graphique radar des cinq piliers cognitifs de Camille Laurent"
                                >
                                    <!-- Grilles concentriques -->
                                    <polygon
                                        points="165,113 186.9,128.9 178.5,154.6 151.5,154.6 143.1,128.9"
                                        fill="none"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <polygon
                                        points="165,90 208.7,121.8 192,173.2 138,173.2 121.3,121.8"
                                        fill="none"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <polygon
                                        points="165,67 230.6,114.7 205.5,191.8 124.5,191.8 99.4,114.7"
                                        fill="none"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <polygon
                                        points="165,44 252.5,107.6 219.1,210.4 110.9,210.4 77.5,107.6"
                                        fill="#FFFFFF"
                                        fill-opacity="0.85"
                                        stroke="rgba(26,29,36,0.16)"
                                        stroke-width="1"
                                    />

                                    <!-- Axes radiaux -->
                                    <line
                                        x1="165"
                                        y1="136"
                                        x2="165"
                                        y2="44"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <line
                                        x1="165"
                                        y1="136"
                                        x2="252.5"
                                        y2="107.6"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <line
                                        x1="165"
                                        y1="136"
                                        x2="219.1"
                                        y2="210.4"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <line
                                        x1="165"
                                        y1="136"
                                        x2="110.9"
                                        y2="210.4"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />
                                    <line
                                        x1="165"
                                        y1="136"
                                        x2="77.5"
                                        y2="107.6"
                                        stroke="rgba(26,29,36,0.08)"
                                        stroke-width="1"
                                    />

                                    <!-- Repère Trimestre 1 (pointillé neutre) -->
                                    <polygon
                                        points="165,64.2 231.5,114.4 205.0,191.1 128.2,186.6 95.9,113.6"
                                        fill="none"
                                        stroke="#737C8C"
                                        stroke-width="1.25"
                                        stroke-dasharray="3 3"
                                    />

                                    <!-- Polygone actif dynamique -->
                                    <polygon
                                        points={currentMode.polygonPoints}
                                        fill={isDifficult
                                            ? '#F7BE49'
                                            : '#13947E'}
                                        fill-opacity={isDifficult
                                            ? '0.24'
                                            : '0.16'}
                                        stroke={isDifficult
                                            ? '#D99B26'
                                            : '#13947E'}
                                        stroke-width="2"
                                        class="ui-transition"
                                    />

                                    <!-- Sommets -->
                                    <g
                                        fill={isDifficult
                                            ? '#D99B26'
                                            : '#13947E'}
                                        stroke="#FFFFFF"
                                        stroke-width="1.5"
                                        class="ui-transition"
                                    >
                                        {#each currentMode.dots as dot}
                                            <circle
                                                cx={dot.cx}
                                                cy={dot.cy}
                                                r="3.5"
                                            />
                                        {/each}
                                    </g>

                                    <!-- Libellés des 5 piliers -->
                                    <g
                                        class="text-[12px] fill-[#292673] font-medium"
                                    >
                                        <text
                                            x="165"
                                            y="18"
                                            text-anchor="middle"
                                        >
                                            Compréhension
                                        </text>
                                        <text
                                            x="165"
                                            y="32"
                                            text-anchor="middle"
                                            class="text-[11px] fill-[#737C8C] tabular-nums"
                                        >
                                            {currentMode.values.comprehension}
                                        </text>

                                        <text
                                            x="260"
                                            y="103"
                                            text-anchor="start"
                                        >
                                            Méthode
                                        </text>
                                        <text
                                            x="260"
                                            y="117"
                                            text-anchor="start"
                                            class="text-[11px] fill-[#737C8C] tabular-nums"
                                        >
                                            {currentMode.values.methode}
                                        </text>

                                        <text
                                            x="220"
                                            y="230"
                                            text-anchor="start"
                                        >
                                            Régularité
                                        </text>
                                        <text
                                            x="220"
                                            y="244"
                                            text-anchor="start"
                                            class="text-[11px] fill-[#737C8C] tabular-nums"
                                        >
                                            {currentMode.values.regularite}
                                        </text>

                                        <text
                                            x="110"
                                            y="230"
                                            text-anchor="end"
                                        >
                                            Raisonnement
                                        </text>
                                        <text
                                            x="110"
                                            y="244"
                                            text-anchor="end"
                                            class="text-[11px] fill-[#737C8C] tabular-nums"
                                        >
                                            {currentMode.values.raisonnement}
                                        </text>

                                        <text
                                            x="70"
                                            y="103"
                                            text-anchor="end"
                                        >
                                            Expression
                                        </text>
                                        <text
                                            x="70"
                                            y="117"
                                            text-anchor="end"
                                            class="text-[11px] fill-[#737C8C] tabular-nums"
                                        >
                                            {currentMode.values.expression}
                                        </text>
                                    </g>
                                </svg>
                            </div>

                            <div
                                class="mt-2 pt-2.5 border-t hairline flex items-center justify-between text-[12px] text-[#737C8C]"
                            >
                                <span class="inline-flex items-center gap-1.5">
                                    <span
                                        class="w-3 border-t border-dashed border-[#737C8C] inline-block"
                                    ></span>
                                    <span>Repère Trimestre 1</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span
                                        class="w-2.5 h-2.5 rounded-[2px] inline-block {isDifficult
                                            ? 'bg-[#F7BE49]/30 border border-[#D99B26]'
                                            : 'bg-[#13947E]/20 border border-[#13947E]'}"
                                    ></span>
                                    <span>Semaine en cours</span>
                                </span>
                            </div>
                        </div>

                        <!-- Relevé chiffré des 5 matières sur 20 + Filet signature -->
                        <div class="md:col-span-6 flex flex-col justify-between">
                            <div
                                class="bg-[#F7F8F9] rounded-[12px] p-4 border hairline"
                            >
                                <div
                                    class="flex items-baseline justify-between mb-3"
                                >
                                    <h2
                                        class="text-[15px] font-semibold text-[#292673]"
                                    >
                                        Relevé par discipline
                                    </h2>
                                    <span
                                        class="text-[13px] text-[#4A5260] tabular-nums"
                                    >
                                        Moyenne :
                                        <strong
                                            class="font-semibold text-[#181C24]"
                                        >
                                            {currentMode.average}
                                        </strong>
                                    </span>
                                </div>

                                <div
                                    class="divide-y divide-[rgba(26,29,36,0.08)]"
                                >
                                    {#each currentMode.subjects as subject}
                                        <div
                                            class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3"
                                        >
                                            <span
                                                class="text-[14px] text-[#181C24] truncate"
                                            >
                                                {subject.name}
                                            </span>
                                            <div
                                                class="flex items-center gap-3 shrink-0 tabular-nums"
                                            >
                                                <div
                                                    class="w-16 sm:w-20 h-1.5 rounded-full bg-[#F0F2F5] overflow-hidden"
                                                >
                                                    <div
                                                        class="h-full rounded-full ui-transition {isDifficult
                                                            ? 'bg-[#F7BE49]'
                                                            : 'bg-[#13947E]'}"
                                                        style="width: {subject.pct}%"
                                                    ></div>
                                                </div>
                                                <span
                                                    class="text-[14px] font-semibold text-[#181C24] w-14 text-right"
                                                >
                                                    {subject.score}/20
                                                </span>
                                            </div>
                                        </div>
                                    {/each}
                                </div>
                            </div>

                            <!-- Observation contextualisée avec filet vertical de marge de 2px -->
                            <div
                                class="mt-4 pl-3.5 py-2.5 pr-3 rounded-r-[8px] border-l-2 ui-transition {isDifficult
                                    ? 'bg-[#FEF6E4] border-[#D99B26]'
                                    : 'bg-[#F0F2F5]/70 border-[#13947E]'}"
                            >
                                <div
                                    class="flex items-center justify-between gap-2 mb-1"
                                >
                                    <span
                                        class="text-[13px] font-semibold {isDifficult
                                            ? 'text-[#B45309]'
                                            : 'text-[#13947E]'}"
                                    >
                                        {currentMode.noteTitle}
                                    </span>
                                    <span
                                        class="text-[12px] text-[#4A5260] tabular-nums"
                                    >
                                        {currentMode.noteTag}
                                    </span>
                                </div>
                                <p
                                    class="text-[14px] text-[#4A5260] leading-[1.5]"
                                >
                                    {currentMode.noteText}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SECTION : TROIS DIMENSIONS (GRILLE 5 / 4 / 3) ==================== -->
        <section id="demarche" class="py-16 lg:py-24 px-6 lg:px-8 border-b hairline">
            <div class="max-w-[1280px] mx-auto">
                <div class="max-w-2xl mb-12">
                    <h2
                        class="text-[28px] sm:text-[32px] font-semibold text-[#292673] tracking-[-0.015em] leading-[1.2]"
                    >
                        Trois dimensions pour situer un résultat
                    </h2>
                    <p class="mt-3 text-[16px] text-[#4A5260] leading-[1.6]">
                        Une note chiffrée constate un écart sans en indiquer
                        l'origine. LogiBloom croise trois regards complémentaires
                        afin d'orienter l'aide au bon endroit.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- 5 colonnes : Les cinq piliers cognitifs -->
                    <article
                        class="lg:col-span-5 bg-white rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div
                                class="flex items-center justify-between text-[#4A5260] mb-4"
                            >
                                <span
                                    class="inline-flex items-center gap-2 text-[13px] font-medium"
                                >
                                    <svg
                                        class="w-4 h-4 text-[#13947E]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"
                                        />
                                    </svg>
                                    <span>Dimension 01</span>
                                </span>
                                <span
                                    class="text-[12px] text-[#737C8C] tabular-nums"
                                >
                                    Échelle 0–100
                                </span>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Cinq piliers cognitifs
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.55] mb-5"
                            >
                                Chaque évaluation renseigne les opérations
                                mentales réellement mobilisées par l'élève,
                                au-delà du seul résultat final.
                            </p>
                            <ul
                                class="divide-y divide-[rgba(26,29,36,0.08)] border-y hairline text-[14px]"
                            >
                                <li
                                    class="py-2.5 flex items-center justify-between gap-2"
                                >
                                    <span class="font-medium text-[#181C24]">
                                        Compréhension
                                    </span>
                                    <span class="text-[#4A5260]">
                                        Saisie des notions et consignes
                                    </span>
                                </li>
                                <li
                                    class="py-2.5 flex items-center justify-between gap-2"
                                >
                                    <span class="font-medium text-[#181C24]">
                                        Méthode
                                    </span>
                                    <span class="text-[#4A5260]">
                                        Organisation et relecture
                                    </span>
                                </li>
                                <li
                                    class="py-2.5 flex items-center justify-between gap-2"
                                >
                                    <span class="font-medium text-[#181C24]">
                                        Régularité
                                    </span>
                                    <span class="text-[#4A5260]">
                                        Révisions espacées dans le temps
                                    </span>
                                </li>
                                <li
                                    class="py-2.5 flex items-center justify-between gap-2"
                                >
                                    <span class="font-medium text-[#181C24]">
                                        Raisonnement
                                    </span>
                                    <span class="text-[#4A5260]">
                                        Transfert et résolution de problèmes
                                    </span>
                                </li>
                                <li
                                    class="py-2.5 flex items-center justify-between gap-2"
                                >
                                    <span class="font-medium text-[#181C24]">
                                        Expression
                                    </span>
                                    <span class="text-[#4A5260]">
                                        Clarté écrite et justification
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div
                            class="mt-5 pl-3 border-l-2 border-[#13947E] text-[13px] text-[#4A5260]"
                        >
                            Co-évalués par l'enseignant et l'élève
                        </div>
                    </article>

                    <!-- 4 colonnes : Progression chiffrée sur 20 -->
                    <article
                        class="lg:col-span-4 bg-white rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div
                                class="inline-flex items-center gap-2 text-[13px] font-medium text-[#4A5260] mb-4"
                            >
                                <svg
                                    class="w-4 h-4 text-[#292673]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 13h4l3-8 4 14 3-6h4"
                                    />
                                </svg>
                                <span>Dimension 02</span>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Progression chiffrée sur 20
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.6]"
                            >
                                Les notes disciplinaires sont comparées au
                                repère individuel de l'élève plutôt qu'à un
                                classement entre pairs. Une baisse ponctuelle
                                déclenche un éclairage ciblé sur le pilier
                                concerné.
                            </p>
                            <div
                                class="mt-6 bg-[#F7F8F9] rounded-[12px] p-4 border hairline space-y-3 text-[13px] tabular-nums"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-[#4A5260]">
                                        Repère trimestriel individuel
                                    </span>
                                    <span class="font-semibold text-[#181C24]">
                                        14,6 / 20
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#4A5260]">
                                        Écart moyen observé
                                    </span>
                                    <span class="font-medium text-[#13947E]">
                                        +0,8 pt
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#4A5260]">
                                        Lecture par compétence
                                    </span>
                                    <span class="font-medium text-[#292673]">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="mt-6 pl-3 border-l-2 border-[#292673] text-[13px] text-[#4A5260]"
                        >
                            Distingue un blocage notionnel d'un oubli
                            méthodologique
                        </div>
                    </article>

                    <!-- 3 colonnes : Contexte vécu déclaré -->
                    <article
                        class="lg:col-span-3 bg-white rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div
                                class="inline-flex items-center gap-2 text-[13px] font-medium text-[#4A5260] mb-4"
                            >
                                <svg
                                    class="w-4 h-4 text-[#B45309]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span>Dimension 03</span>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Contexte vécu déclaré
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.6]"
                            >
                                L'élève peut signaler une semaine chargée, une
                                fatigue passagère ou un événement personnel.
                                L'équipe éducative adapte alors sa lecture des
                                évaluations de la période.
                            </p>
                        </div>
                        <div
                            class="mt-6 pl-3 border-l-2 border-[#D99B26] text-[13px] text-[#4A5260]"
                        >
                            Signalement sobre, confidentiel et réversible
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ==================== SECTION : UN ESPACE ADAPTÉ À CHAQUE RÔLE ==================== -->
        <section
            id="profils"
            class="py-16 lg:py-24 px-6 lg:px-8 bg-white border-b hairline"
        >
            <div class="max-w-[1280px] mx-auto">
                <div class="max-w-2xl mb-12">
                    <h2
                        class="text-[28px] sm:text-[32px] font-semibold text-[#292673] tracking-[-0.015em] leading-[1.2]"
                    >
                        Un espace adapté à chaque rôle
                    </h2>
                    <p class="mt-3 text-[16px] text-[#4A5260] leading-[1.6]">
                        Chaque acteur accède aux informations utiles à sa
                        mission, dans un cadre lisible et respectueux de la
                        confidentialité de l'élève.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Carte Élève -->
                    <article
                        class="bg-[#F7F8F9] rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-2.5 py-1 rounded-[8px] bg-[#E7F5F2] text-[#13947E] text-[13px] font-medium"
                                >
                                    Élève
                                </span>
                                <svg
                                    class="w-4 h-4 text-[#4A5260]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                    />
                                </svg>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Comprendre sa manière d'apprendre
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.6] mb-5"
                            >
                                L'élève visualise ses points d'appui sur le
                                radar cognitif, identifie les leviers à
                                travailler avant un contrôle et déclare son
                                rythme de semaine.
                            </p>
                            <ul
                                class="space-y-2 text-[14px] text-[#4A5260] border-t hairline pt-4 mb-6"
                            >
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#13947E]"
                                    ></span>
                                    <span>
                                        Auto-évaluation guidée après chaque
                                        devoir
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#13947E]"
                                    ></span>
                                    <span>
                                        Conseils méthodologiques ciblés par
                                        pilier
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#13947E]"
                                    ></span>
                                    <span>
                                        Déclaration simple d'une période
                                        difficile
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <Link
                            href={toUrl(auth.user ? dashboard() : register())}
                            class="w-full text-center py-2.5 px-4 text-[14px] font-medium text-[#292673] bg-white hover:bg-[#F0F2F5] border hairline-strong rounded-[8px] ui-transition"
                        >
                            {auth.user
                                ? 'Accéder à mon espace'
                                : 'Créer un espace Élève'}
                        </Link>
                    </article>

                    <!-- Carte Enseignant -->
                    <article
                        class="bg-[#F7F8F9] rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-2.5 py-1 rounded-[8px] bg-[#ECECF7] text-[#292673] text-[13px] font-medium"
                                >
                                    Enseignant
                                </span>
                                <svg
                                    class="w-4 h-4 text-[#4A5260]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                    />
                                </svg>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Cibler l'accompagnement en classe
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.6] mb-5"
                            >
                                L'enseignant repère en un coup d'œil les besoins
                                méthodologiques d'une classe et contextualise
                                les résultats individuels sans saisie superflue.
                            </p>
                            <ul
                                class="space-y-2 text-[14px] text-[#4A5260] border-t hairline pt-4 mb-6"
                            >
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#292673]"
                                    ></span>
                                    <span>
                                        Pondération rapide des évaluations par
                                        pilier
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#292673]"
                                    ></span>
                                    <span>
                                        Repérage discret des élèves en période
                                        difficile
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#292673]"
                                    ></span>
                                    <span>
                                        Synthèse prête pour les conseils de
                                        classe
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <Link
                            href={toUrl(auth.user ? dashboard() : register())}
                            class="w-full text-center py-2.5 px-4 text-[14px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                        >
                            {auth.user
                                ? 'Accéder à mon espace'
                                : 'Créer un espace Enseignant'}
                        </Link>
                    </article>

                    <!-- Carte Parent -->
                    <article
                        class="bg-[#F7F8F9] rounded-[16px] p-6 border hairline flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-2.5 py-1 rounded-[8px] bg-[#FEF6E4] text-[#B45309] text-[13px] font-medium"
                                >
                                    Parent
                                </span>
                                <svg
                                    class="w-4 h-4 text-[#4A5260]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </div>
                            <h3
                                class="text-[20px] font-semibold text-[#292673] mb-2"
                            >
                                Accompagner à la maison avec calme
                            </h3>
                            <p
                                class="text-[15px] text-[#4A5260] leading-[1.6] mb-5"
                            >
                                Les parents accèdent à une lecture sereine des
                                progrès de leur enfant et aux observations de
                                l'équipe éducative pour soutenir les bonnes
                                habitudes de travail.
                            </p>
                            <ul
                                class="space-y-2 text-[14px] text-[#4A5260] border-t hairline pt-4 mb-6"
                            >
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#D99B26]"
                                    ></span>
                                    <span>
                                        Comparaison lisible d'un trimestre à
                                        l'autre
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#D99B26]"
                                    ></span>
                                    <span>
                                        Pistes concrètes d'aide aux devoirs sans
                                        pression
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-[#D99B26]"
                                    ></span>
                                    <span>
                                        Lien direct avec les observations des
                                        enseignants
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <Link
                            href={toUrl(auth.user ? dashboard() : register())}
                            class="w-full text-center py-2.5 px-4 text-[14px] font-medium text-[#292673] bg-white hover:bg-[#F0F2F5] border hairline-strong rounded-[8px] ui-transition"
                        >
                            {auth.user
                                ? 'Accéder à mon espace'
                                : 'Créer un espace Parent'}
                        </Link>
                    </article>
                </div>
            </div>
        </section>

        <!-- ==================== SECTION APPEL À L'ACTION SOBRE ==================== -->
        <section class="py-16 lg:py-20 px-6 lg:px-8">
            <div
                class="max-w-[1280px] mx-auto bg-white rounded-[16px] p-8 lg:p-12 border hairline-strong flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6"
            >
                <div class="max-w-2xl">
                    <h2
                        class="text-[24px] sm:text-[28px] font-semibold text-[#292673] tracking-[-0.015em] leading-[1.25]"
                    >
                        Mettre en place un suivi pédagogique clair dès ce
                        trimestre
                    </h2>
                    <p class="mt-2 text-[16px] text-[#4A5260] leading-[1.6]">
                        Ouverture immédiate d'un espace individuel ou
                        d'établissement. Données hébergées en Europe, sans
                        publicité ni revente d'informations scolaires.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    {#if auth.user}
                        <Link
                            href={toUrl(dashboard())}
                            class="px-5 py-3 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                        >
                            Accéder au tableau de bord
                        </Link>
                    {:else}
                        <Link
                            href={toUrl(login())}
                            class="px-5 py-3 text-[15px] font-medium text-[#292673] bg-[#F7F8F9] hover:bg-[#F0F2F5] border hairline-strong rounded-[8px] ui-transition"
                        >
                            Connexion
                        </Link>
                        <Link
                            href={toUrl(register())}
                            class="px-5 py-3 text-[15px] font-medium text-white bg-[#13947E] hover:bg-[#0F7A68] rounded-[8px] ui-transition"
                        >
                            Créer un compte
                        </Link>
                    {/if}
                </div>
            </div>
        </section>
    </main>

    <!-- ==================== PIED DE PAGE ÉPURÉ ==================== -->
    <footer class="bg-white border-t hairline py-8 px-6 lg:px-8">
        <div
            class="max-w-[1280px] mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6"
        >
            <div class="flex items-center gap-3">
                <svg
                    class="w-7 h-6 shrink-0"
                    viewBox="0 0 88 78"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <path
                        d="M27.5 44C25.5 34.5 31.5 25 44 25C56.5 25 62.5 34.5 60.5 44C56.5 49 49.5 54 44 58.5C38.5 54 31.5 49 27.5 44Z"
                        fill="#F7BE49"
                    />
                    <polygon
                        points="44,4 73,15.5 44,26.5 15,15.5"
                        fill="#292673"
                    />
                    <path
                        d="M28.5 21.8L27 30C33.5 34.8 39 36.8 44 36.8C49 36.8 54.5 34.8 61 30L59.5 21.8L44 28L28.5 21.8Z"
                        fill="#292673"
                    />
                    <path
                        d="M4.5 51.8C19 51.8 32 56.2 44 65.5C56 56.2 69 51.8 83.5 51.8L75.5 74.5C63.5 72.5 53 72.8 44 75.2C35 72.8 24.5 72.5 12.5 74.5L4.5 51.8Z"
                        fill="#13947E"
                    />
                </svg>
                <div>
                    <div class="text-[15px] font-semibold text-[#292673]">
                        LogiBloom
                    </div>
                    <p class="text-[13px] text-[#737C8C]">
                        Plateforme pédagogique libre • Conception sobre et
                        faible empreinte numérique
                    </p>
                </div>
            </div>

            <div
                class="flex flex-wrap items-center gap-6 text-[13px] text-[#4A5260]"
            >
                <a href="#demarche" class="hover:text-[#292673] ui-transition">
                    Démarche
                </a>
                <a href="#apercu" class="hover:text-[#292673] ui-transition">
                    Aperçu élève
                </a>
                <a href="#profils" class="hover:text-[#292673] ui-transition">
                    Profils
                </a>
                <span>Conformité RGPD UE</span>
            </div>
        </div>
    </footer>
</div>
