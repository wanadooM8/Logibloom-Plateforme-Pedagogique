<script>
    import { Link, useForm } from '@inertiajs/svelte';

    // parcours : [{ id, nom, niveau, matieres_count, notions_count }]
    let { parcours = [] } = $props();

    const classes = [
        'CP', 'CE1', 'CE2', 'CM1', 'CM2',
        'Sixième', 'Cinquième', 'Quatrième', 'Troisième',
        'Seconde', 'Première', 'Terminale',
    ];

    const profils = {
        DISC: ['Dominant (D)', 'Influent (I)', 'Stable (S)', 'Consciencieux (C)'],
        Ennéagramme: Array.from({ length: 9 }, (_, i) => `Type ${i + 1}`),
    };

    const aujourdhui = new Date().toISOString().slice(0, 10);

    const form = useForm({
        prenom: '',
        nom: '',
        classe: '',
        parcours_id: null,
        date_naiss: '',
        /*date_debut: aujourdhui,*/
        /*date_fin: '',*/
        accord_responsable: '',
        methode_profil: '',
        type_profil: '',
        email_parent: '',
        inscrire_un_autre: false,
    });

    let voirTous = $state(false);

    // Parcours proposés pour la classe choisie en premier, puis les autres
    const parcoursTries = $derived(
        [...parcours].sort(
            (a, b) => Number(b.niveau === form.classe) - Number(a.niveau === form.classe)
        )
    );
    const parcoursVisibles = $derived(voirTous ? parcoursTries : parcoursTries.slice(0, 3));
    const parcoursChoisi = $derived(parcours.find((p) => p.id === form.parcours_id));

    function onClasseChange() {
        const propose = parcours.find((p) => p.niveau === form.classe);
        if (propose) form.parcours_id = propose.id;
    }

    function onMethodeChange() {
        form.type_profil = '';
    }

    function formatDate(iso) {
        if (!iso) return '—';
        const texte = new Date(`${iso}T00:00:00`).toLocaleDateString('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
        });
        return texte.charAt(0).toUpperCase() + texte.slice(1);
    }

    function envoyer(autre) {
        form.inscrire_un_autre = autre;
        form.post('/apprenants');
    }

    const champ =
        'w-full rounded-md border border-indigo-300 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-200';
    const carte = 'rounded-xl border border-slate-200 bg-white p-6';
</script>

<svelte:head>
    <title>Inscrire un apprenant</title>
</svelte:head>

{#snippet erreur(message)}
    {#if message}<p class="mt-1 text-xs text-red-600">{message}</p>{/if}
{/snippet}

<main class="min-h-screen bg-slate-50 p-8 text-slate-900">
    <header>
        <h1 class="text-3xl font-bold">Inscrire un apprenant</h1>
        <p class="mt-1 text-sm text-slate-600">
            Renseignez l’élève que vous suivez. Son profil restera vide jusqu’au premier bilan de séance.
        </p>
    </header>

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <form
            class="space-y-6"
            onsubmit={(e) => {
                e.preventDefault();
                envoyer(false);
            }}
        >
            <p class="text-sm text-slate-600">
                Tous les champs sont obligatoires, sauf ceux marqués « facultatif ».
            </p>

            <!-- 1. Élève -->
            <section class={carte}>
                <h2 class="text-xl font-semibold">1. Qui est l’élève ?</h2>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="prenom" class="mb-2 block text-sm font-semibold">Prénom de l’élève</label>
                        <input id="prenom" type="text" class={champ} bind:value={form.prenom} />
                        {@render erreur(form.errors.prenom)}
                    </div>
                    <div>
                        <label for="nom" class="mb-2 block text-sm font-semibold">Nom de l’élève</label>
                        <input id="nom" type="text" class={champ} bind:value={form.nom} />
                        {@render erreur(form.errors.nom)}
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="classe" class="mb-2 block text-sm font-semibold">Classe</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">
                            Elle sert à vous proposer le parcours de ce niveau et à adapter le vocabulaire des séances.
                        </p>
                        <select id="classe" class={champ} bind:value={form.classe} onchange={onClasseChange}>
                            <option value="" disabled>Choisissez</option>
                            {#each classes as classe}
                                <option value={classe}>{classe}</option>
                            {/each}
                        </select>
                        {@render erreur(form.errors.classe)}
                    </div>
                    <div>
                        <label for="date_naiss" class="mb-2 block text-sm font-semibold">Date de naissance</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">Format jj/mm/aaaa.</p>
                        <input id="date_naiss" type="date" class={champ} bind:value={form.date_naiss} />
                        {@render erreur(form.errors.date_naiss)}
                    </div>
                </div>
            </section>

            <!-- 2. Parcours -->
            <section class={carte}>
                <h2 class="text-xl font-semibold">2. Quel parcours va-t-il suivre ?</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Un parcours correspond à un niveau ou à un programme. Vous pourrez en ajouter un autre depuis sa fiche.
                </p>

                {#if parcours.length === 0}
                    <p class="mt-4 text-sm text-slate-500">Aucun parcours disponible pour le moment.</p>
                {:else}
                    <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                        {#each parcoursVisibles as p (p.id)}
                            <label
                                class="flex cursor-pointer items-center gap-4 border-b border-slate-200 px-4 py-4 last:border-b-0 {form.parcours_id === p.id ? 'bg-indigo-50' : 'bg-white hover:bg-slate-50'}"
                            >
                                <input
                                    type="radio"
                                    name="parcours"
                                    class="h-5 w-5 accent-indigo-800"
                                    value={p.id}
                                    bind:group={form.parcours_id}
                                />
                                <div class="flex-1">
                                    <p class="text-sm font-semibold">{p.nom}</p>
                                    <p class="text-xs text-slate-600">
                                        {p.matieres_count} matières · {p.notions_count} notions
                                    </p>
                                </div>
                                {#if form.classe && p.niveau === form.classe}
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-600 px-3 py-1 text-xs font-semibold text-sky-700">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12l3 3 5-6" />
                                        </svg>
                                        Proposé pour la classe {form.classe}
                                    </span>
                                {/if}
                            </label>
                        {/each}
                    </div>

                    {#if parcours.length > 3}
                        <button
                            type="button"
                            class="mt-4 inline-flex items-center gap-1.5 px-2 text-sm font-semibold text-indigo-800 hover:underline"
                            onclick={() => (voirTous = !voirTous)}
                        >
                            <svg class="h-4 w-4 transition-transform {voirTous ? 'rotate-180' : ''}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                            {voirTous ? 'Voir moins de parcours' : `Voir tous les parcours (${parcours.length})`}
                        </button>
                    {/if}
                {/if}
                {@render erreur(form.errors.parcours_id)}
            </section>

            <!-- 4. Dates -->
             <!--
            <section class={carte}>
                <h2 class="text-xl font-semibold">4. Quand commence-t-il ?</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Les dates sont propres à cet élève. Vous pourrez les changer depuis sa fiche.
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="date_debut" class="block text-sm font-semibold">Date de début</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">Format jj/mm/aaaa.</p>
                        <input id="date_debut" type="date" class={champ}  /> bind:value={form.date_debut}
                        {@render erreur(form.errors.date_debut)}
                    </div>
                    <div>
                        <label for="date_fin" class="block text-sm font-semibold">Date de fin prévue (facultatif)</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">Laissez vide si aucune fin n’est prévue.</p> 
                        <input id="date_fin" type="date" class={champ} />  min={form.date_debut} bind:value={form.date_fin}
                        {@render erreur(form.errors.date_fin)}
                    </div>
                </div>
            </section>-->

            <!-- 5. Données personnelles -->
            <section class={carte}>
                <h2 class="text-xl font-semibold">5. Données personnelles</h2>

                <div class="mt-5 sm:max-w-[calc(50%-0.5rem)]">
                    <label for="accord" class="block text-sm font-semibold">Accord du responsable légal</label>
                    <p class="mb-2 mt-1 text-xs text-slate-600">
                        Obligatoire : les données d’un élève ne sont enregistrées qu’avec cet accord.
                    </p>
                    <select id="accord" class={champ} bind:value={form.accord_responsable}>
                        <option value="" disabled>Choisissez</option>
                        <option value="oui">Accord obtenu</option>
                        <option value="non">Accord non obtenu</option>
                    </select>
                    {@render erreur(form.errors.accord_responsable)}
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="methode" class="block text-sm font-semibold">Profil de personnalité · méthode (facultatif)</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">DISC ou Ennéagramme, si le profil est déjà établi.</p>
                        <select id="methode" class={champ} bind:value={form.methode_profil} onchange={onMethodeChange}>
                            <option value="">Pas encore établi</option>
                            {#each Object.keys(profils) as methode}
                                <option value={methode}>{methode}</option>
                            {/each}
                        </select>
                        {@render erreur(form.errors.methode_profil)}
                    </div>

                    <div>
                        <label for="type_profil" class="block text-sm font-semibold">Type de profil</label>
                        <p class="mb-2 mt-1 text-xs text-slate-600">La liste dépend de la méthode choisie.</p>
                        <select
                            id="type_profil"
                            class="{champ} {form.methode_profil ? '' : 'cursor-not-allowed border-dashed bg-slate-50 text-slate-500'}"
                            disabled={!form.methode_profil}
                            bind:value={form.type_profil}
                        >
                            <option value="">
                                {form.methode_profil ? 'Choisissez' : 'Choisissez d’abord une méthode'}
                            </option>
                            {#each profils[form.methode_profil] ?? [] as type}
                                <option value={type}>{type}</option>
                            {/each}
                        </select>
                        {@render erreur(form.errors.type_profil)}
                    </div>
                </div>

                <div class="mt-6 sm:max-w-[calc(50%-0.5rem)]">
                    <label for="email_parent" class="block text-sm font-semibold">Adresse e-mail du parent (facultatif)</label>
                    <p class="mb-2 mt-1 text-xs text-slate-600">Exemple : parent@exemple.fr</p>
                    <input id="email_parent" type="email" class={champ} bind:value={form.email_parent} />
                    {@render erreur(form.errors.email_parent)}
                </div>
            </section>

            <!-- Actions -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <Link href="/apprenants" class="px-2 text-sm font-semibold text-indigo-800 hover:underline">
                    Annuler
                </Link>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        class="rounded-md border-2 border-indigo-800 bg-white px-5 py-3 text-sm font-semibold text-indigo-900 hover:bg-indigo-50 disabled:opacity-60"
                        disabled={form.processing}
                        onclick={() => envoyer(true)}
                    >
                        Enregistrer et inscrire un autre
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-md bg-indigo-800 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-900 disabled:opacity-60"
                        disabled={form.processing}
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Inscrire l’apprenant
                    </button>
                </div>
            </div>
        </form>

        <!-- Récapitulatif -->
        <aside class="h-fit space-y-4 rounded-xl border border-slate-200 bg-white p-6 lg:sticky lg:top-8">
            <h2 class="text-xl font-semibold">Récapitulatif</h2>

            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Élève</dt>
                    <dd class="font-semibold">
                        {#if form.prenom || form.nom}
                            {form.prenom} {form.nom}{form.classe ? ` · ${form.classe}` : ''}
                        {:else}
                            —
                        {/if}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Parcours</dt>
                    <dd class="font-semibold">{parcoursChoisi?.nom ?? '—'}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Début</dt>
                    <dd class="font-semibold">{formatDate(form.date_debut)}</dd>
                </div>
            </dl>

            <div class="flex gap-3 rounded-lg border-2 border-sky-500 bg-sky-50 p-4 text-sm">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 11v5M12 8h.01" />
                </svg>
                <p>
                    <span class="font-semibold">Le récapitulatif se met à jour</span><br />
                    à chaque choix.
                </p>
            </div>
        </aside>
    </div>
</main>