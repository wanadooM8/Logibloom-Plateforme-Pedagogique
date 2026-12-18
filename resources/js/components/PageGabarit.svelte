<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ChevronLeft from '@lucide/svelte/icons/chevron-left';
    import type { Snippet } from 'svelte';

    /**
     * Gabarit commun aux pages de contenu (Séances, Métriques…) : même fond, même largeur, même en-tête.
     */
    let {
        titre,
        description,
        retour,
        actions,
        entete,
        children,
    }: {
        titre: string;
        description?: string;
        retour?: { href: string; libelle: string };
        actions?: Snippet;
        entete?: Snippet;
        children: Snippet;
    } = $props();
</script>

<div class="flex-1 bg-lb-bg text-lb-text">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-6 md:px-8 md:py-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                {#if retour}
                    <Link
                        href={retour.href}
                        class="mb-2 inline-flex items-center gap-1.5 text-sm font-medium text-lb-primary hover:underline"
                    >
                        <ChevronLeft class="size-4" />
                        {retour.libelle}
                    </Link>
                {/if}
                <h1 class="text-3xl font-bold tracking-tight break-words md:text-4xl">{titre}</h1>
                {#if description}
                    <p class="mt-1 text-sm text-lb-muted">{description}</p>
                {/if}
                {@render entete?.()}
            </div>
            {#if actions}
                <div class="flex flex-wrap gap-2 sm:shrink-0 sm:justify-end">
                    {@render actions()}
                </div>
            {/if}
        </header>

        {@render children()}
    </div>
</div>
