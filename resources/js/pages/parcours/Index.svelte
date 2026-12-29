<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Parcours', href: '/parcours' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Copy from '@lucide/svelte/icons/copy';
    import Plus from '@lucide/svelte/icons/plus';
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardFooter,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import type { ParcoursItem } from '@/lib/parcours';
    import { styles } from '@/lib/styles';

    let {
        parcours = [],
    }: {
        parcours?: ParcoursItem[];
    } = $props();

    function hasApprenants(item: ParcoursItem): boolean {
        return (
            (item.en_cours_count ?? 0) +
                (item.a_venir_count ?? 0) +
                (item.termines_count ?? 0) >
            0
        );
    }
</script>

<AppHead title="Parcours" />

<div class="flex flex-1 flex-col gap-6 bg-lb-bg p-4 text-lb-text md:p-6">
    <header class="flex flex-col gap-4">
        <div>
            <h1 class="text-[1.75rem] font-bold tracking-tight text-lb-text">
                Parcours
            </h1>
            <p class="mt-1 text-sm text-lb-muted">
                Un parcours correspond à un niveau ou à un programme (6e, 4e,
                remise à niveau...). Il regroupe des matières, et chaque matière
                des notions notées avec un coefficient.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <Button
                variant="outline"
                class="{styles.boutonSecondaire} h-11 px-5 text-sm font-semibold"
                asChild
            >
                {#snippet children(props)}
                    <Link href="/parcours/modeles" class={props.class}>
                        <Copy class="size-5" />
                        Partir d'un modèle
                    </Link>
                {/snippet}
            </Button>

            <Button
                variant="default"
                class="{styles.boutonPrincipal} h-11 px-5 text-sm font-semibold"
                asChild
            >
                {#snippet children(props)}
                    <Link href="/parcours/create" class={props.class}>
                        <Plus class="size-5" />
                        Nouveau parcours
                    </Link>
                {/snippet}
            </Button>
        </div>
    </header>

    {#if parcours.length === 0}
        <Card class="{styles.carte} py-8 text-center">
            <CardContent class="flex flex-col items-center gap-3 px-4">
                <p class="text-sm text-lb-muted">
                    Aucun parcours enregistré pour le moment.
                </p>
                <Button
                    variant="default"
                    class="{styles.boutonPrincipal} h-11 px-5 text-sm font-semibold"
                    asChild
                >
                    {#snippet children(props)}
                        <Link href="/parcours/create" class={props.class}>
                            <Plus class="size-5" />
                            Créer un parcours
                        </Link>
                    {/snippet}
                </Button>
            </CardContent>
        </Card>
    {:else}
        <div class="grid gap-4 md:grid-cols-2">
            {#each parcours as item (item.id_parcours)}
                {@const notionsCount = item.notions_count ?? 0}
                {@const enCoursCount = item.en_cours_count ?? 0}
                {@const aVenirCount = item.a_venir_count ?? 0}
                {@const terminesCount = item.termines_count ?? 0}

                <Card class="{styles.carte} justify-between gap-3 py-4">
                    <CardHeader class="gap-1 px-4">
                        <CardTitle class="text-base font-bold">
                            {item.nom}
                        </CardTitle>
                        <CardDescription class="text-xs text-lb-muted">
                            {item.niveau}
                        </CardDescription>
                    </CardHeader>

                    <CardContent class="flex flex-col gap-3 px-4">
                        {#if item.matieres && item.matieres.length > 0}
                            <div class="flex flex-wrap gap-2">
                                {#each item.matieres as matiere (matiere.id_matiere)}
                                    <Badge
                                        variant="outline"
                                        class="border-lb-border bg-lb-surface px-2.5 py-0.5 text-[0.7rem] font-medium text-lb-text"
                                    >
                                        {matiere.nom}
                                    </Badge>
                                {/each}
                            </div>
                        {/if}

                        <div
                            class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-lb-text tabular-nums"
                        >
                            <span>
                                <strong class="font-semibold text-lb-text"
                                    >{notionsCount}</strong
                                >
                                {notionsCount > 1 ? 'notions' : 'notion'}
                            </span>
                            <span>
                                <strong class="font-semibold text-lb-text"
                                    >{enCoursCount}</strong
                                >
                                en cours
                            </span>
                            <span>
                                <strong class="font-semibold text-lb-text"
                                    >{aVenirCount}</strong
                                >
                                à venir
                            </span>
                            <span>
                                <strong class="font-semibold text-lb-text"
                                    >{terminesCount}</strong
                                >
                                {terminesCount > 1 ? 'terminés' : 'terminé'}
                            </span>
                        </div>

                        {#if !hasApprenants(item)}
                            <p class="text-xs text-lb-muted">
                                Aucun apprenant inscrit pour l'instant.
                            </p>
                        {/if}
                    </CardContent>

                    <CardFooter class="gap-2 px-4 pt-1">
                        <Button
                            variant="outline"
                            class="{styles.boutonSecondaire} h-11 px-5 text-sm font-semibold"
                            asChild
                        >
                            {#snippet children(props)}
                                <Link
                                    href={`/parcours/${item.id_parcours}/dupliquer`}
                                    class={props.class}
                                >
                                    <Copy class="size-5" />
                                    Dupliquer
                                </Link>
                            {/snippet}
                        </Button>

                        <Button
                            variant="default"
                            class="{styles.boutonPrincipal} h-11 px-5 text-sm font-semibold"
                            asChild
                        >
                            {#snippet children(props)}
                                <Link
                                    href={`/parcours/${item.id_parcours}`}
                                    class={props.class}
                                >
                                    Ouvrir
                                </Link>
                            {/snippet}
                        </Button>
                    </CardFooter>
                </Card>
            {/each}
        </div>
    {/if}

    <p class="mt-auto pt-2 text-xs text-lb-muted">
        Un parcours n'a pas de date : le début, la fin prévue et le statut sont
        propres à chaque apprenant. Les matières suivies se choisissent à
        l'inscription.
    </p>
</div>
