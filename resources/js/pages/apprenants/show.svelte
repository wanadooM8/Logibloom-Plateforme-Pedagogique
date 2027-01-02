<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import type { ResponsableLegal } from '@/lib/responsables';

    type Apprenant = {
        id_appr: number;
        nom: string;
        prenom: string;
        niveau: string;
        date_naiss: string;
        descriptif: string | null;
        disc: string | null;
        enneagramme: string | null;
        responsables_legaux: ResponsableLegal[];
    };

    // Les relations ne sont pas encore envoyées par le controller :
    // on les déclare optionnelles pour brancher les données plus tard sans toucher à la vue.
    type Parcours = {
        id: number;
        nom: string;
        statut: string;
        debut: string;
        fin_prevue: string;
        matieres: unknown[];
    };

    let {
        apprenant,
        parcours = [],
        profilMetacognitif = null,
        progression = [],
    }: {
        apprenant: Apprenant;
        parcours?: Parcours[];
        profilMetacognitif?: unknown | null;
        progression?: unknown[];
    } = $props();

    const onglets = [
        { id: 'apercu', label: 'Vue d’ensemble' },
        { id: 'notions', label: 'Notions' },
        { id: 'seances', label: 'Séances' },
        { id: 'profil', label: 'Profil' },
    ] as const;

    let ongletActif = $state<(typeof onglets)[number]['id']>('apercu');

    const initiales = $derived(
        `${apprenant.prenom?.[0] ?? ''}${apprenant.nom?.[0] ?? ''}`.toUpperCase(),
    );

    const age = $derived.by(() => {
        const naissance = new Date(apprenant.date_naiss);
        if (Number.isNaN(naissance.getTime())) return null;
        const now = new Date();
        let a = now.getFullYear() - naissance.getFullYear();
        const anniversairePasse =
            now.getMonth() > naissance.getMonth() ||
            (now.getMonth() === naissance.getMonth() && now.getDate() >= naissance.getDate());
        if (!anniversairePasse) a -= 1;
        return a;
    });

    const profil = $derived(
        apprenant.disc
            ? `DISC : ${apprenant.disc}`
            : apprenant.enneagramme
              ? `Ennéagramme : ${apprenant.enneagramme}`
              : null,
    );

    const sousTitre = $derived(
        [apprenant.niveau, age !== null ? `${age} ans` : null, profil].filter(Boolean).join(' · '),
    );

    function supprimer() {
        if (
            confirm(
                `Supprimer définitivement ${apprenant.prenom} ${apprenant.nom} ? Cette action est irréversible.`,
            )
        ) {
            router.delete(`/apprenants/${apprenant.id_appr}`);
        }
    }
</script>

<svelte:head>
    <title>{apprenant.prenom} {apprenant.nom} · LogiBloom</title>
</svelte:head>

<div class="mx-auto w-full max-w-6xl space-y-6 p-6 text-slate-900">
    <!-- Retour -->
    <Link href="/apprenants" class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-800 hover:underline">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Retour aux apprenants
    </Link>

    <!-- En-tête -->
    <header class="flex items-center gap-4">
        <div
            class="flex size-16 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xl font-medium text-indigo-900"
            aria-hidden="true"
        >
            {initiales}
        </div>
        <div class="min-w-0">
            <h1 class="truncate text-3xl font-semibold">{apprenant.prenom} {apprenant.nom}</h1>
            <p class="text-sm text-slate-500">{sousTitre}</p>
        </div>
    </header>

    <!-- Actions -->
    <div class="flex flex-wrap items-center gap-3">
        <Link href={`/apprenants/${apprenant.id_appr}/edit`} class="btn-secondaire">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M4 20h4L19 9l-4-4L4 16v4zM14 6l4 4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Modifier
        </Link>

        <button
            type="button"
            onclick={supprimer}
            class="inline-flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v7m4-7v7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Supprimer définitivement
        </button>

        <button type="button" disabled class="btn-secondaire">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M3 5h18v4H3zM5 9v10h14V9M10 13h4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Archiver
        </button>

        <button type="button" disabled class="btn-secondaire">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M4 5h16v14H4zM4 9h16M8 3v4m8-4v4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Planifier une séance
        </button>

        <button type="button" disabled class="btn-secondaire">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M12 4v12m0 0-4-4m4 4 4-4M4 20h16" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Exporter les données
        </button>
    </div>

    <!-- Onglets -->
    <nav class="border-b border-slate-200" aria-label="Sections de la fiche">
        <ul class="flex gap-1" role="tablist">
            {#each onglets as onglet (onglet.id)}
                <li role="presentation">
                    <button
                        type="button"
                        role="tab"
                        aria-selected={ongletActif === onglet.id}
                        onclick={() => (ongletActif = onglet.id)}
                        class="-mb-px border-b-2 px-4 py-3 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-indigo-800
                            {ongletActif === onglet.id
                            ? 'border-indigo-800 text-indigo-900'
                            : 'border-transparent text-slate-600 hover:text-indigo-900'}"
                    >
                        {onglet.label}
                    </button>
                </li>
            {/each}
        </ul>
    </nav>

    {#if ongletActif === 'apercu'}
        <!-- Parcours suivi -->
        <section class="rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="titre-parcours">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="max-w-xl">
                    <h2 id="titre-parcours" class="text-xl font-medium">Parcours suivi</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Les dates et les matières suivies sont propres à cet élève. Les moyennes sont pondérées par les
                        coefficients des notions.
                    </p>
                </div>
                <button type="button" disabled class="btn-secondaire">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                    </svg>
                    Ajouter un parcours
                </button>
            </div>

            {#if parcours.length === 0}
                <div class="mt-6 rounded-lg border border-dashed border-slate-300 px-6 py-10 text-center">
                    <p class="font-medium">Aucun parcours pour le moment</p>
                    <p class="mt-1 text-sm text-slate-500">
                        Ajoutez un parcours pour suivre les matières, les notions acquises et les moyennes de {apprenant.prenom}.
                    </p>
                </div>
            {:else}
                <!-- À remplacer par la liste des parcours quand les données existeront -->
                <ul class="mt-6 space-y-4">
                    {#each parcours as p (p.id)}
                        <li class="rounded-lg border border-slate-200 p-4">
                            <p class="font-medium">{p.nom}</p>
                            <p class="text-sm text-slate-500">Commencé le {p.debut} · fin prévue le {p.fin_prevue}</p>
                        </li>
                    {/each}
                </ul>
            {/if}
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Profil métacognitif -->
            <section class="rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="titre-meta">
                <h2 id="titre-meta" class="text-xl font-medium">Profil métacognitif</h2>
                <p class="mt-1 text-sm text-slate-500">Cinq piliers, comparés au début de la période.</p>

                {#if !profilMetacognitif}
                    <div class="mt-6 rounded-lg border border-dashed border-slate-300 px-6 py-10 text-center">
                        <p class="font-medium">Pas encore de données</p>
                        <p class="mt-1 text-sm text-slate-500">
                            Le profil apparaîtra après les premières séances évaluées.
                        </p>
                    </div>
                {:else}
                    <!-- Radar à brancher ici -->
                {/if}
            </section>

            <!-- Progression dans le temps -->
            <section class="rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="titre-progression">
                <h2 id="titre-progression" class="text-xl font-medium">Progression dans le temps</h2>
                <p class="mt-1 text-sm text-slate-500">Notes sur 20 et tendance, sur les 8 dernières séances.</p>

                {#if progression.length === 0}
                    <div class="mt-6 rounded-lg border border-dashed border-slate-300 px-6 py-10 text-center">
                        <p class="font-medium">Pas encore de séance</p>
                        <p class="mt-1 text-sm text-slate-500">
                            La courbe s’affichera dès la première note enregistrée.
                        </p>
                    </div>
                {:else}
                    <!-- Courbe à brancher ici -->
                {/if}
            </section>
        </div>
    {:else if ongletActif === 'profil'}
        <section class="rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="titre-profil">
            <h2 id="titre-profil" class="text-xl font-medium">Profil</h2>

            <dl class="mt-4 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500">Prénom</dt>
                    <dd class="font-medium">{apprenant.prenom}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Nom</dt>
                    <dd class="font-medium">{apprenant.nom}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Niveau</dt>
                    <dd class="font-medium">{apprenant.niveau}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Date de naissance</dt>
                    <dd class="font-medium">
                        {new Date(apprenant.date_naiss).toLocaleDateString('fr-FR', { dateStyle: 'long' })}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Profil DISC</dt>
                    <dd class="font-medium">{apprenant.disc ?? 'Non renseigné'}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Ennéagramme</dt>
                    <dd class="font-medium">{apprenant.enneagramme ?? 'Non renseigné'}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-slate-500">Descriptif</dt>
                    <dd class="font-medium">{apprenant.descriptif || 'Aucun descriptif'}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="titre-responsables">
            <h2 id="titre-responsables" class="text-xl font-medium">Responsables légaux</h2>

            {#if apprenant.responsables_legaux.length === 0}
                <p class="mt-4 text-sm text-slate-500">
                    Aucun responsable légal renseigné. Utilisez « Modifier » pour en ajouter.
                </p>
            {:else}
                <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                    {#each apprenant.responsables_legaux as responsable (responsable.id_parent)}
                        <li class="min-w-0 rounded-lg border border-slate-200 p-4">
                            <p class="font-medium">{responsable.prenom} {responsable.nom}</p>
                            <p class="mt-1 text-sm break-words">
                                <a class="text-indigo-800 hover:underline" href={`mailto:${responsable.email}`}>{responsable.email}</a>
                            </p>
                            <p class="text-sm">
                                <a class="text-indigo-800 hover:underline" href={`tel:${responsable.telephone.replace(/[^+\d]/g, '')}`}>{responsable.telephone}</a>
                            </p>
                        </li>
                    {/each}
                </ul>
            {/if}
        </section>
    {:else if ongletActif === 'notions'}
        <section class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <p class="font-medium">Aucune notion suivie</p>
            <p class="mt-1 text-sm text-slate-500">
                Les notions apparaîtront ici une fois un parcours ajouté.
            </p>
        </section>
    {:else}
        <section class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <p class="font-medium">Aucune séance</p>
            <p class="mt-1 text-sm text-slate-500">L’historique des séances de {apprenant.prenom} apparaîtra ici.</p>
        </section>
    {/if}
</div>

<style>
    .btn-secondaire {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 2px solid #3730a3;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #3730a3;
        background: white;
    }
    .btn-secondaire:hover:not(:disabled) {
        background: #eef2ff;
    }
    .btn-secondaire:focus-visible {
        outline: 2px solid #3730a3;
        outline-offset: 2px;
    }
    .btn-secondaire:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
</style>