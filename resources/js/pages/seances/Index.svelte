<script module lang="ts">
    import { index } from '@/routes/seances';

    export const layout = {
        breadcrumbs: [{ title: 'Séances', href: index() }],
    };
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import Calendar from '@lucide/svelte/icons/calendar';
    import CalendarDays from '@lucide/svelte/icons/calendar-days';
    import CalendarPlus from '@lucide/svelte/icons/calendar-plus';
    import CircleCheck from '@lucide/svelte/icons/circle-check';
    import ClipboardPen from '@lucide/svelte/icons/clipboard-pen';
    import List from '@lucide/svelte/icons/list';
    import Search from '@lucide/svelte/icons/search';
    import AppHead from '@/components/AppHead.svelte';
    import LigneSeance from '@/components/seances/LigneSeance.svelte';
    import PageSeances from '@/components/seances/PageSeances.svelte';
    import SemaineSeances from '@/components/seances/SemaineSeances.svelte';
    import {
        libellesEtatPluriel,
        styles,
        type EtatSeance,
        type SeanceResume,
    } from '@/lib/seances';
    import { cn } from '@/lib/utils';
    import { create } from '@/routes/seances';

    type Vue = 'liste' | 'semaine';
    type Filtres = {
        search: string;
        etat: EtatSeance | null;
        vue: Vue;
        semaine: string;
    };
    type Pagination = {
        data: SeanceResume[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };

    let {
        seances,
        semaine,
        compteurs,
        total,
        filters,
        aDesApprenants,
    }: {
        seances: Pagination | null;
        semaine: SeanceResume[] | null;
        compteurs: Record<EtatSeance | 'toutes', number>;
        total: number;
        filters: Filtres;
        aDesApprenants: boolean;
    } = $props();

    // svelte-ignore state_referenced_locally
    let recherche = $state(filters.search);

    const nombre = (valeur: number) =>
        new Intl.NumberFormat('fr-FR').format(valeur);

    const nombreResultats = $derived(
        filters.vue === 'liste'
            ? (seances?.total ?? 0)
            : (semaine?.length ?? 0),
    );

    /** Recharge la page avec les filtres modifiés ; les valeurs par défaut sont retirées de l'URL. */
    function filtrer(changements: Partial<Filtres>) {
        const suivants = { ...filters, search: recherche.trim(), ...changements };

        router.get(
            index.url(),
            {
                search: suivants.search || undefined,
                etat: suivants.etat ?? undefined,
                vue: suivants.vue === 'liste' ? undefined : suivants.vue,
                semaine:
                    suivants.vue === 'semaine' ? suivants.semaine : undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }

    function rechercher(event: SubmitEvent) {
        event.preventDefault();
        filtrer({});
    }

    const vues: Array<{ valeur: Vue; libelle: string; icone: typeof List }> = [
        { valeur: 'liste', libelle: 'Liste', icone: List },
        { valeur: 'semaine', libelle: 'Semaine', icone: CalendarDays },
    ];

    const etats: Array<{
        valeur: EtatSeance | null;
        libelle: string;
        icone: typeof List | null;
    }> = [
        { valeur: null, libelle: 'Toutes', icone: null },
        {
            valeur: 'a_evaluer',
            libelle: libellesEtatPluriel.a_evaluer,
            icone: ClipboardPen,
        },
        { valeur: 'prevue', libelle: libellesEtatPluriel.prevue, icone: Calendar },
        {
            valeur: 'terminee',
            libelle: libellesEtatPluriel.terminee,
            icone: CircleCheck,
        },
    ];
</script>

<AppHead title="Séances" />

<PageSeances
    titre="Séances"
    description={`${nombre(total)} séance${total > 1 ? 's' : ''} au total`}
>
    {#snippet actions()}
        {#if aDesApprenants}
            <Link
                href={create.url()}
                class="w-full sm:w-auto {styles.lien} h-11 px-5 {styles.boutonPrincipal}"
            >
                <CalendarPlus class="size-5" />
                Planifier une séance
            </Link>
        {/if}
    {/snippet}

    <section class={cn(styles.carte, 'flex flex-col gap-5 p-4 sm:p-6')}>
        <h2 class="text-xl font-semibold">Rechercher et filtrer</h2>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold">Affichage</legend>
            <div class="flex flex-wrap gap-2">
                {#each vues as option (option.valeur)}
                    <button
                        type="button"
                        aria-pressed={filters.vue === option.valeur}
                        onclick={() => filtrer({ vue: option.valeur })}
                        class={cn(
                            styles.pastille,
                            filters.vue === option.valeur
                                ? styles.pastilleActive
                                : styles.pastilleInactive,
                        )}
                    >
                        <option.icone class="size-4" />
                        {option.libelle}
                    </button>
                {/each}
            </div>
        </fieldset>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold">État de la séance</legend>
            <div class="flex flex-col items-start gap-2 sm:flex-row sm:flex-wrap">
                {#each etats as option (option.libelle)}
                    {@const actif = filters.etat === option.valeur}
                    <button
                        type="button"
                        aria-pressed={actif}
                        onclick={() => filtrer({ etat: option.valeur })}
                        class={cn(
                            styles.pastille,
                            actif ? styles.pastilleActive : styles.pastilleInactive,
                        )}
                    >
                        {#if option.icone}
                            <option.icone class="size-4" />
                        {/if}
                        {option.libelle}
                        <span
                            class="rounded-full border border-current/30 bg-lb-surface px-2 py-0.5 text-xs font-bold text-lb-text"
                        >
                            {nombre(compteurs[option.valeur ?? 'toutes'])}
                        </span>
                    </button>
                {/each}
            </div>
        </fieldset>

        <form onsubmit={rechercher} role="search">
            <label for="recherche" class="mb-2 block text-sm font-semibold">
                Nom ou prénom de l’apprenant
            </label>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="recherche"
                    bind:value={recherche}
                    type="search"
                    class="{styles.champ} sm:max-w-xl"
                    placeholder="Ou titre de la séance"
                />
                <button
                    type="submit"
                    class="{styles.lien} h-11 self-start {styles.boutonSecondaire}"
                >
                    <Search class="size-4" />
                    Rechercher
                </button>
            </div>
        </form>
    </section>

    <p class="text-sm text-lb-muted" aria-live="polite">
        {nombre(nombreResultats)} résultat{nombreResultats > 1 ? 's' : ''}
        {filters.vue === 'semaine' ? 'cette semaine' : ''}
    </p>

    {#if filters.vue === 'semaine' && semaine}
        <SemaineSeances
            seances={semaine}
            lundi={filters.semaine}
            onchanger={(lundi) => filtrer({ semaine: lundi })}
        />
    {:else if seances && seances.data.length}
        <section class={cn(styles.carte, 'overflow-hidden')}>
            <div
                class="hidden grid-cols-[9.5rem_minmax(0,1fr)_8rem_auto] gap-x-4 border-b border-lb-divider px-6 py-3 text-sm font-semibold text-lb-muted md:grid"
                aria-hidden="true"
            >
                <span>Date</span>
                <span>Apprenant · séance et matière</span>
                <span>État</span>
                <span class="w-5"></span>
            </div>
            <div class="divide-y divide-lb-divider">
                {#each seances.data as seance (seance.id_seance)}
                    <LigneSeance {seance} />
                {/each}
            </div>
        </section>

        {#if seances.last_page > 1}
            <nav
                class="flex items-center justify-between gap-3"
                aria-label="Pagination"
            >
                {#if seances.prev_page_url}
                    <Link
                        href={seances.prev_page_url}
                        preserveScroll
                        class="{styles.lien} {styles.boutonSecondaire}"
                    >
                        Précédent
                    </Link>
                {:else}
                    <span></span>
                {/if}
                <span class="text-sm text-lb-muted">
                    Page {seances.current_page} sur {seances.last_page}
                </span>
                {#if seances.next_page_url}
                    <Link
                        href={seances.next_page_url}
                        preserveScroll
                        class="{styles.lien} {styles.boutonSecondaire}"
                    >
                        Suivant
                    </Link>
                {:else}
                    <span></span>
                {/if}
            </nav>
        {/if}
    {:else}
        <section class={cn(styles.carte, 'px-6 py-14 text-center')}>
            <div
                class="mx-auto flex size-14 items-center justify-center rounded-full bg-lb-primary-soft text-lb-primary"
            >
                <CalendarDays class="size-7" />
            </div>
            {#if total === 0}
                <h2 class="mt-4 text-xl font-bold">Aucune séance planifiée</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-lb-muted">
                    {aDesApprenants
                        ? 'Créez une séance pour commencer à travailler avec vos apprenants.'
                        : 'Ajoutez d’abord un apprenant avant de planifier sa première séance.'}
                </p>
            {:else}
                <h2 class="mt-4 text-xl font-bold">Aucune séance trouvée</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-lb-muted">
                    Aucune séance ne correspond à ces filtres.
                </p>
            {/if}
        </section>
    {/if}
</PageSeances>
