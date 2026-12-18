<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ChevronLeft from '@lucide/svelte/icons/chevron-left';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import StatutBadge from '@/components/seances/StatutBadge.svelte';
    import {
        cleJour,
        dateSeance,
        formaterDuree,
        formaterHeure,
        matieresSeance,
        nomsApprenants,
        styles,
        type SeanceResume,
    } from '@/lib/seances';
    import { cn } from '@/lib/utils';
    import { show } from '@/routes/seances';

    let {
        seances,
        lundi,
        onchanger,
    }: {
        seances: SeanceResume[];
        /** Lundi de la semaine affichée, « AAAA-MM-JJ ». */
        lundi: string;
        onchanger: (lundi: string) => void;
    } = $props();

    const aujourdHui = cleJour(new Date());

    function decaler(jours: number): string {
        const date = new Date(`${lundi}T00:00`);
        date.setDate(date.getDate() + jours);

        return cleJour(date);
    }

    function lundiCourant(): string {
        const date = new Date();
        date.setDate(date.getDate() - ((date.getDay() + 6) % 7));

        return cleJour(date);
    }

    const jours = $derived(
        Array.from({ length: 7 }, (_, index) => {
            const date = new Date(`${lundi}T00:00`);
            date.setDate(date.getDate() + index);
            const cle = cleJour(date);

            return {
                cle,
                date,
                seances: seances.filter(
                    (seance) => cleJour(dateSeance(seance)) === cle,
                ),
            };
        }),
    );

    const libelleSemaine = $derived.by(() => {
        const debut = jours[0].date;
        const fin = jours[6].date;
        const format = (date: Date, options: Intl.DateTimeFormatOptions) =>
            new Intl.DateTimeFormat('fr-FR', options).format(date);

        return debut.getMonth() === fin.getMonth()
            ? `Du ${debut.getDate()} au ${format(fin, { day: 'numeric', month: 'long', year: 'numeric' })}`
            : `Du ${format(debut, { day: 'numeric', month: 'long' })} au ${format(fin, { day: 'numeric', month: 'long', year: 'numeric' })}`;
    });
</script>

<section class={styles.carte}>
    <div
        class="flex flex-wrap items-center justify-between gap-3 border-b border-lb-divider px-4 py-3 sm:px-6"
    >
        <h2 class="text-lg font-semibold">{libelleSemaine}</h2>
        <div class="flex items-center gap-1">
            <button
                type="button"
                class="{styles.lien} h-9 {styles.boutonTexte}"
                onclick={() => onchanger(lundiCourant())}
                disabled={lundi === lundiCourant()}
            >
                Cette semaine
            </button>
            <button
                type="button"
                class={styles.boutonIcone}
                onclick={() => onchanger(decaler(-7))}
                aria-label="Semaine précédente"
            >
                <ChevronLeft class="size-5" />
            </button>
            <button
                type="button"
                class={styles.boutonIcone}
                onclick={() => onchanger(decaler(7))}
                aria-label="Semaine suivante"
            >
                <ChevronRight class="size-5" />
            </button>
        </div>
    </div>

    <!-- Bureau : 7 colonnes. Mobile et tablette : un jour par ligne. -->
    <ol class="grid divide-y divide-lb-divider lg:grid-cols-7 lg:divide-x lg:divide-y-0">
        {#each jours as jour (jour.cle)}
            {@const estAujourdhui = jour.cle === aujourdHui}
            <li
                class={cn(
                    'flex min-w-0 flex-col gap-2 p-3 lg:min-h-64',
                    estAujourdhui && 'bg-lb-primary-soft/40',
                )}
            >
                <p class="flex items-baseline gap-1.5 text-sm lg:flex-col lg:items-start lg:gap-0">
                    <span class="font-semibold text-lb-muted capitalize">
                        {new Intl.DateTimeFormat('fr-FR', { weekday: 'long' }).format(jour.date)}
                    </span>
                    <span
                        class={cn(
                            'font-bold lg:text-xl',
                            estAujourdhui && 'text-lb-primary',
                        )}
                    >
                        {jour.date.getDate()}
                    </span>
                </p>

                {#if jour.seances.length}
                    <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                        {#each jour.seances as seance (seance.id_seance)}
                            {@const matieres = matieresSeance(seance)}
                            <li>
                                <Link
                                    href={show.url(seance.id_seance)}
                                    class="block rounded-lg border border-lb-divider bg-lb-surface p-2.5 text-sm transition-colors hover:border-lb-primary hover:bg-lb-primary-soft/40 focus-visible:outline-2 focus-visible:outline-lb-focus"
                                >
                                    <span class="block text-xs font-semibold text-lb-muted">
                                        {formaterHeure(dateSeance(seance))} · {formaterDuree(seance.duree)}
                                    </span>
                                    <span class="mt-0.5 block font-semibold break-words">
                                        {nomsApprenants(seance.apprenants)}
                                    </span>
                                    {#if matieres.length}
                                        <span class="block truncate text-xs text-lb-muted">
                                            {matieres.map((matiere) => matiere.nom).join(', ')}
                                        </span>
                                    {/if}
                                    <StatutBadge etat={seance.etat} class="mt-2" />
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {:else}
                    <p class="text-xs text-lb-muted lg:hidden">Aucune séance</p>
                {/if}
            </li>
        {/each}
    </ol>
</section>
