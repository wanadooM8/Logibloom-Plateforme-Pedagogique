<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import StatutBadge from '@/components/seances/StatutBadge.svelte';
    import {
        dateSeance,
        formaterDuree,
        formaterHeure,
        formaterJourMoisCourt,
        matieresSeance,
        nomsApprenants,
        type SeanceResume,
    } from '@/lib/seances';
    import { show } from '@/routes/seances';

    let { seance }: { seance: SeanceResume } = $props();

    const date = $derived(dateSeance(seance));
    const matieres = $derived(matieresSeance(seance));
</script>

<!-- Toute la ligne est cliquable : le lien du nom s'étend sur la ligne (after:inset-0). -->
<article
    class="relative grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 px-4 py-4 transition-colors hover:bg-lb-primary-soft/40 sm:px-6 md:grid-cols-[9.5rem_minmax(0,1fr)_8rem_auto]"
>
    <div class="flex items-center gap-4">
        <div class="w-14 text-center leading-tight">
            <p class="text-2xl font-bold">{date.getDate()}</p>
            <p class="text-xs text-lb-muted">{formaterJourMoisCourt(date)}</p>
        </div>
        <div class="hidden text-sm leading-tight sm:block">
            <p class="font-semibold">{formaterHeure(date)}</p>
            <p class="text-xs text-lb-muted">{formaterDuree(seance.duree)}</p>
        </div>
    </div>

    <div class="min-w-0">
        <Link
            href={show.url(seance.id_seance)}
            class="block truncate font-semibold text-lb-text after:absolute after:inset-0 after:content-[''] hover:text-lb-primary focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-lb-focus"
        >
            {nomsApprenants(seance.apprenants)}
        </Link>
        <p class="truncate text-xs text-lb-muted">
            <span class="sm:hidden">{formaterHeure(date)} · {formaterDuree(seance.duree)} · </span>{seance.titre}
        </p>
        {#if matieres.length}
            <ul class="mt-1.5 flex flex-wrap gap-1.5">
                {#each matieres as matiere (matiere.id_matiere)}
                    <li class="rounded-full border border-lb-border px-2.5 py-0.5 text-xs font-semibold">
                        {matiere.nom}
                    </li>
                {/each}
            </ul>
        {/if}
    </div>

    <div class="col-start-2 row-start-2 md:col-start-auto md:row-start-auto">
        <StatutBadge etat={seance.etat} />
    </div>

    <ChevronRight class="size-5 text-lb-muted" aria-hidden="true" />
</article>
