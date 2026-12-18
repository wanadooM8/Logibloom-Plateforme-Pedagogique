<script>
    import { Link } from '@inertiajs/svelte';

    let { apprenants = [] } = $props();

    let selection = $state([]);

    const toutSelectionne = $derived(
        apprenants.length > 0 && selection.length === apprenants.length
    );

    function toggleTout(e) {
        selection = e.target.checked ? apprenants.map((a) => a.id_appr) : [];
    }

    function initiales(a) {
        return `${a.prenom?.[0] ?? ''}${a.nom?.[0] ?? ''}`.toUpperCase();
    }

    function sousTitre(a) {
        return [a.niveau, a.age ? `${a.age} ans` : null].filter(Boolean).join(' · ');
    }
</script>

<svelte:head>
    <title>Apprenants</title>
</svelte:head>

<main class="min-h-screen bg-slate-50 p-8 text-slate-900">
    <!-- En-tête -->
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Apprenants</h1>
            <p class="mt-1 text-xs text-slate-500">
                {apprenants.length.toLocaleString('fr-FR')} apprenants suivis
            </p>
        </div>

        <div class="flex gap-3">
            <!-- Import pas encore disponible : bouton désactivé plutôt qu'un lien vers une page inexistante -->
            <button
                type="button"
                disabled
                class="inline-flex cursor-not-allowed items-center gap-2 rounded-md border border-indigo-800 bg-white px-4 py-2 text-sm font-semibold text-indigo-900 opacity-50"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3M12 4v12m0-12l-4 4m4-4l4 4" />
                </svg>
                Importer une liste
            </button>

            <Link
                href="/apprenants/create"
                class="inline-flex items-center gap-2 rounded-md bg-indigo-800 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-900"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM19 8v6M22 11h-6" />
                </svg>
                Inscrire un apprenant
            </Link>
        </div>
    </header>

    <!-- Résultats + sélection -->
    <div class="mt-10 flex items-end justify-between">
        <p class="text-xs text-slate-500">
            {apprenants.length.toLocaleString('fr-FR')} résultats
        </p>
    </div>

    <label class="mt-4 flex items-center justify-end gap-2 text-sm text-slate-700">
        <input
            type="checkbox"
            class="h-4 w-4 rounded border-slate-400 accent-indigo-800"
            checked={toutSelectionne}
            onchange={toggleTout}
        />
        Sélectionner les apprenants de cette page
    </label>

    <!-- Tableau -->
    {#if apprenants.length === 0}
        <p class="mt-4 rounded-lg border border-slate-200 bg-white p-6 text-center text-slate-500">
            Aucun apprenant pour le moment.
        </p>
    {:else}
        <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold text-slate-700">
                        <th class="px-5 py-4">Apprenant</th>
                        <th class="px-4 py-4">Matières suivies</th>
                        <th class="px-4 py-4">Avancement</th>
                        <th class="px-4 py-4">Dernière séance</th>
                        <th class="px-5 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    {#each apprenants as apprenant (apprenant.id_appr)}
                        {@const matieres = apprenant.matieres ?? []}
                        {@const avancement = apprenant.avancement ?? 0}
                        <tr class="hover:bg-slate-50">
                            <!-- Apprenant -->
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-slate-400 accent-indigo-800"
                                        value={apprenant.id_appr}
                                        bind:group={selection}
                                    />
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-800">
                                        {initiales(apprenant)}
                                    </span>
                                    <div>
                                        <p class="font-semibold">{apprenant.prenom} {apprenant.nom}</p>
                                        <p class="text-xs text-slate-500">{sousTitre(apprenant)}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Matières -->
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1.5">
                                    {#each matieres.slice(0, 2) as matiere}
                                        <span class="rounded-full border border-slate-400 px-2.5 py-0.5 text-xs font-medium text-indigo-900">
                                            {matiere}
                                        </span>
                                    {/each}
                                    {#if matieres.length > 2}
                                        <span class="rounded-full border border-slate-400 px-2.5 py-0.5 text-xs font-medium text-indigo-900">
                                            +{matieres.length - 2}
                                        </span>
                                    {/if}
                                </div>
                            </td>

                            <!-- Avancement -->
                            <td class="px-4 py-3">
                                <div class="h-2 w-32 overflow-hidden rounded-full bg-slate-200">
                                    <div
                                        class="h-full rounded-full bg-indigo-800"
                                        style="width: {avancement}%"
                                    ></div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{avancement} % en moyenne</p>
                            </td>

                            <!-- Dernière séance -->
                            <td class="px-4 py-3 text-xs text-slate-600">
                                {apprenant.derniere_seance ?? 'Aucune'}
                            </td>

                            <!-- Action -->
                            <td class="px-5 py-3 text-right">
                                <Link
                                    href={`/apprenants/${apprenant.id_appr}`}
                                    class="inline-block rounded-md border border-indigo-800 px-4 py-2 text-xs font-semibold text-indigo-900 hover:bg-indigo-50"
                                >
                                    Voir la fiche
                                </Link>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>
    {/if}
</main>