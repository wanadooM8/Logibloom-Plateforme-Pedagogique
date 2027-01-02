<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import ResponsablesLegauxChamps from '@/components/apprenants/ResponsablesLegauxChamps.svelte';
    import { versSaisie, type ResponsableLegal } from '@/lib/responsables';

    type Apprenant = {
        id_appr: number;
        nom: string;
        prenom: string;
        date_naiss: string;
        niveau: string;
        descriptif: string | null;
        accord_donnees: boolean;
        enneagramme: string | null;
        disc: string | null;
        responsables_legaux: ResponsableLegal[];
    };

    let { apprenant }: { apprenant: Apprenant } = $props();

    const form = useForm(() => ({
        nom: apprenant.nom,
        prenom: apprenant.prenom,
        // Le modèle caste la date en ISO (2012-05-04T00:00:00Z) : l'input date attend AAAA-MM-JJ.
        date_naiss: apprenant.date_naiss.slice(0, 10),
        niveau: apprenant.niveau,
        descriptif: apprenant.descriptif ?? '',
        accord_donnees: apprenant.accord_donnees,
        enneagramme: apprenant.enneagramme,
        disc: apprenant.disc,
        responsables: apprenant.responsables_legaux.map(versSaisie),
    }));

    function enregistrer(event: SubmitEvent) {
        event.preventDefault();
        form.put(`/apprenants/${apprenant.id_appr}`);
    }
</script>

<svelte:head>
    <title>Modifier {apprenant.prenom} {apprenant.nom}</title>
</svelte:head>

<main class="min-h-screen bg-slate-50 p-8 text-slate-900">
    <Link href={`/apprenants/${apprenant.id_appr}`} class="text-sm font-semibold text-indigo-800 hover:underline">
        Retour à la fiche
    </Link>

    <h1 class="mt-4 text-3xl font-bold">Modifier l’apprenant</h1>

    <form class="mt-8 max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6" onsubmit={enregistrer}>
        <div>
            <label for="prenom" class="mb-2 block text-sm font-semibold">Prénom</label>
            <input id="prenom" class="w-full rounded-md border border-slate-300 px-3 py-2" bind:value={form.prenom} />
            {#if form.errors.prenom}<p class="mt-1 text-sm text-red-600">{form.errors.prenom}</p>{/if}
        </div>

        <div>
            <label for="nom" class="mb-2 block text-sm font-semibold">Nom</label>
            <input id="nom" class="w-full rounded-md border border-slate-300 px-3 py-2" bind:value={form.nom} />
            {#if form.errors.nom}<p class="mt-1 text-sm text-red-600">{form.errors.nom}</p>{/if}
        </div>

        <div>
            <label for="niveau" class="mb-2 block text-sm font-semibold">Niveau</label>
            <input id="niveau" class="w-full rounded-md border border-slate-300 px-3 py-2" bind:value={form.niveau} />
            {#if form.errors.niveau}<p class="mt-1 text-sm text-red-600">{form.errors.niveau}</p>{/if}
        </div>

        <div>
            <label for="date_naiss" class="mb-2 block text-sm font-semibold">Date de naissance</label>
            <input id="date_naiss" type="date" class="w-full rounded-md border border-slate-300 px-3 py-2" bind:value={form.date_naiss} />
            {#if form.errors.date_naiss}<p class="mt-1 text-sm text-red-600">{form.errors.date_naiss}</p>{/if}
        </div>

        <div>
            <label for="descriptif" class="mb-2 block text-sm font-semibold">Descriptif</label>
            <textarea id="descriptif" class="w-full rounded-md border border-slate-300 px-3 py-2" bind:value={form.descriptif}></textarea>
            {#if form.errors.descriptif}<p class="mt-1 text-sm text-red-600">{form.errors.descriptif}</p>{/if}
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" bind:checked={form.accord_donnees} />
            Accord pour l’utilisation des données
        </label>

        <section class="border-t border-slate-200 pt-5" aria-labelledby="titre-responsables">
            <h2 id="titre-responsables" class="mb-4 text-xl font-semibold">Responsables légaux</h2>
            <ResponsablesLegauxChamps
                bind:responsables={form.responsables}
                erreurs={form.errors}
                onretrait={() => form.clearErrors()}
            />
        </section>

        <button type="submit" class="rounded-md bg-indigo-800 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-900" disabled={form.processing}>
            Enregistrer
        </button>
    </form>
</main>
