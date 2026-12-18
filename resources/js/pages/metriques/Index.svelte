<script module lang="ts">
    import { index } from '@/routes/metriques';

    export const layout = {
        breadcrumbs: [{ title: 'Métriques', href: index() }],
    };
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import ChevronDown from '@lucide/svelte/icons/chevron-down';
    import Gauge from '@lucide/svelte/icons/gauge';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import Sigma from '@lucide/svelte/icons/sigma';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import PageGabarit from '@/components/PageGabarit.svelte';
    import type { Metrique } from '@/lib/metriques';
    import { styles } from '@/lib/styles';
    import { cn } from '@/lib/utils';
    import { create, destroy, edit } from '@/routes/metriques';

    let {
        metriques,
        total,
        piliers,
        filters,
    }: {
        metriques: Metrique[];
        total: number;
        piliers: string[];
        filters: { search: string; pilier: string | null };
    } = $props();

    // svelte-ignore state_referenced_locally
    let recherche = $state(filters.search);
    let replies = $state<string[]>([]);

    /** Groupes dans l'ordre des piliers ; les piliers sans métrique sont masqués. */
    const groupes = $derived(
        piliers
            .map((pilier) => ({
                pilier,
                metriques: metriques.filter(
                    (metrique) => metrique.pilier_cognitif === pilier,
                ),
            }))
            .filter((groupe) => groupe.metriques.length > 0),
    );

    function filtrer(changements: { pilier?: string | null } = {}) {
        const pilier =
            'pilier' in changements ? changements.pilier : filters.pilier;

        router.get(
            index.url(),
            {
                search: recherche.trim() || undefined,
                pilier: pilier || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }

    function rechercher(event: SubmitEvent) {
        event.preventDefault();
        filtrer();
    }

    function basculer(pilier: string) {
        replies = replies.includes(pilier)
            ? replies.filter((item) => item !== pilier)
            : [...replies, pilier];
    }

    function supprimer(metrique: Metrique) {
        const avertissement = metrique.evaluations_count
            ? `\n\nElle a été évaluée ${metrique.evaluations_count} fois : ces évaluations seront aussi supprimées.`
            : '';

        if (
            window.confirm(
                `Supprimer la métrique « ${metrique.nom} » ?${avertissement}`,
            )
        ) {
            router.delete(destroy.url(metrique.id_metrique), {
                preserveScroll: true,
            });
        }
    }

    const pluriel = (nombre: number, mot: string) =>
        `${nombre} ${mot}${nombre > 1 ? 's' : ''}`;
</script>

<AppHead title="Métriques" />

<PageGabarit
    titre="Métriques"
    description={`${pluriel(total, 'métrique')} réparties dans ${piliers.length} piliers cognitifs. Une métrique mesure un aspect cognitif pendant la séance et appartient à un seul pilier.`}
>
    {#snippet actions()}
        <Link
            href={create.url()}
            class="w-full sm:w-auto {styles.lien} h-11 px-5 {styles.boutonPrincipal}"
        >
            <Plus class="size-5" />
            Ajouter une métrique
        </Link>
    {/snippet}

    <section class={cn(styles.carte, 'p-4 sm:p-6')}>
        <h2 class="mb-4 text-lg font-semibold">Rechercher et filtrer</h2>
        <form
            onsubmit={rechercher}
            role="search"
            class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_minmax(0,14rem)_auto] sm:items-end"
        >
            <div>
                <label for="recherche" class="mb-2 block text-sm font-semibold">
                    Nom de la métrique
                </label>
                <input
                    id="recherche"
                    bind:value={recherche}
                    type="search"
                    class={styles.champ}
                    placeholder="Ex. : concentration"
                />
            </div>
            <div>
                <label for="pilier" class="mb-2 block text-sm font-semibold">
                    Pilier cognitif
                </label>
                <select
                    id="pilier"
                    class={styles.champ}
                    value={filters.pilier ?? ''}
                    onchange={(event) =>
                        filtrer({ pilier: event.currentTarget.value || null })}
                >
                    <option value="">Tous les piliers</option>
                    {#each piliers as pilier (pilier)}
                        <option value={pilier}>{pilier}</option>
                    {/each}
                </select>
            </div>
            <button
                type="submit"
                class="{styles.lien} h-11 {styles.boutonSecondaire}"
            >
                <Search class="size-4" />
                Rechercher
            </button>
        </form>
    </section>

    <p class="text-sm font-semibold" aria-live="polite">
        {pluriel(metriques.length, 'résultat')}{metriques.length
            ? ' · regroupés par pilier'
            : ''}
    </p>

    {#if groupes.length}
        <section class={cn(styles.carte, 'overflow-hidden')}>
            <div
                class="hidden grid-cols-[minmax(0,1fr)_12rem_6rem] gap-x-4 border-b border-lb-divider px-6 py-3 text-sm font-semibold text-lb-muted md:grid"
                aria-hidden="true"
            >
                <span>Métrique</span>
                <span>Utilisation</span>
                <span></span>
            </div>

            {#each groupes as groupe (groupe.pilier)}
                {@const ouvert = !replies.includes(groupe.pilier)}
                <h3>
                    <button
                        type="button"
                        onclick={() => basculer(groupe.pilier)}
                        aria-expanded={ouvert}
                        class="flex w-full items-center gap-2 border-b border-lb-divider bg-lb-bg px-4 py-3 text-left sm:px-6"
                    >
                        <ChevronDown
                            class={cn(
                                'size-5 transition-transform',
                                !ouvert && '-rotate-90',
                            )}
                        />
                        <span class="text-lg font-medium">{groupe.pilier}</span>
                        <span class="text-sm text-lb-muted">
                            · {pluriel(groupe.metriques.length, 'métrique')}
                        </span>
                    </button>
                </h3>

                {#if ouvert}
                    <ul class="divide-y divide-lb-divider border-b border-lb-divider last:border-b-0">
                        {#each groupe.metriques as metrique (metrique.id_metrique)}
                            <li
                                class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 px-4 py-4 sm:px-6 md:grid-cols-[minmax(0,1fr)_12rem_6rem]"
                            >
                                <div class="min-w-0">
                                    <p class="font-semibold break-words">
                                        {metrique.nom}
                                    </p>
                                    {#if metrique.description}
                                        <p class="text-sm text-lb-muted">
                                            {metrique.description}
                                        </p>
                                    {/if}
                                    {#if metrique.indicateur}
                                        <span
                                            class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-lb-info bg-lb-info-bg px-2.5 py-0.5 text-xs font-semibold text-lb-info"
                                        >
                                            <Sigma class="size-3.5" />
                                            Sert à un calcul
                                        </span>
                                    {/if}
                                </div>

                                <p
                                    class="col-start-1 row-start-2 text-sm text-lb-muted md:col-start-auto md:row-start-auto"
                                >
                                    {metrique.evaluations_count
                                        ? `Évaluée ${metrique.evaluations_count} fois`
                                        : 'Jamais évaluée'}
                                </p>

                                <div
                                    class="col-start-2 row-span-2 row-start-1 flex justify-end gap-1 md:col-start-auto md:row-span-1 md:row-start-auto"
                                >
                                    <Link
                                        href={edit.url(metrique.id_metrique)}
                                        class="inline-flex size-10 items-center justify-center rounded-lg border border-lb-border text-lb-text transition-colors hover:border-lb-primary hover:bg-lb-primary-soft hover:text-lb-primary"
                                        aria-label={`Modifier ${metrique.nom}`}
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        onclick={() => supprimer(metrique)}
                                        class="inline-flex size-10 items-center justify-center rounded-lg text-lb-error transition-colors hover:bg-lb-error-bg"
                                        aria-label={`Supprimer ${metrique.nom}`}
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </li>
                        {/each}
                    </ul>
                {/if}
            {/each}
        </section>
    {:else}
        <section class={cn(styles.carte, 'px-6 py-14 text-center')}>
            <div
                class="mx-auto flex size-14 items-center justify-center rounded-full bg-lb-primary-soft text-lb-primary"
            >
                <Gauge class="size-7" />
            </div>
            {#if total === 0}
                <h2 class="mt-4 text-xl font-bold">Aucune métrique</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-lb-muted">
                    Créez une métrique pour mesurer un aspect cognitif de vos
                    apprenants pendant les séances.
                </p>
                <Link
                    href={create.url()}
                    class="mt-5 {styles.lien} {styles.boutonPrincipal}"
                >
                    <Plus class="size-4" />
                    Ajouter une métrique
                </Link>
            {:else}
                <h2 class="mt-4 text-xl font-bold">Aucune métrique trouvée</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-lb-muted">
                    Aucune métrique ne correspond à ces filtres.
                </p>
            {/if}
        </section>
    {/if}
</PageGabarit>
