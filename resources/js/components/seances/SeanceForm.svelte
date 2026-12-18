<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import BookOpen from '@lucide/svelte/icons/book-open';
    import Lightbulb from '@lucide/svelte/icons/lightbulb';
    import Route from '@lucide/svelte/icons/route';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PageSeances from '@/components/seances/PageSeances.svelte';
    import { Button } from '@/components/ui/button';
    import {
        coefficientNotion,
        styles,
        type ApprenantResume,
        type MatiereResume,
        type ParcoursResume,
    } from '@/lib/seances';
    import { cn } from '@/lib/utils';
    import { index, show, store, update } from '@/routes/seances';

    type NotionOption = { id_notion: number; nom: string; id_matiere: number };
    type SeanceEdition = {
        id_seance: number;
        titre: string;
        date_debut: string;
        duree: number;
        apprenants: Array<{ id_appr: number }>;
        notions: Array<{ id_notion: number; id_matiere: number }>;
        evaluations_notions: Array<{ id_notion: number; coef: number }>;
    };

    let {
        seance,
        apprenants,
        matieres,
        notions,
        parcours,
    }: {
        seance?: SeanceEdition;
        apprenants: ApprenantResume[];
        matieres: MatiereResume[];
        notions: NotionOption[];
        parcours: ParcoursResume[];
    } = $props();

    /* Valeurs initiales du formulaire : les props ne changent pas pendant la saisie. */
    /* svelte-ignore state_referenced_locally */
    const enEdition = seance !== undefined;
    /* svelte-ignore state_referenced_locally */
    let titre = $state(seance?.titre ?? '');
    /* svelte-ignore state_referenced_locally */
    let dateDebut = $state(seance?.date_debut ?? '');
    /* svelte-ignore state_referenced_locally */
    let duree = $state(seance ? String(seance.duree) : '60');
    /* svelte-ignore state_referenced_locally */
    let apprenantIds = $state<number[]>(seance?.apprenants.map((apprenant) => apprenant.id_appr) ?? []);
    /* svelte-ignore state_referenced_locally */
    let matiereId = $state<number | null>(seance?.notions[0]?.id_matiere ?? null);
    /* svelte-ignore state_referenced_locally */
    let notionIds = $state<number[]>(seance?.notions.map((notion) => notion.id_notion) ?? []);
    /* svelte-ignore state_referenced_locally */
    let coefficients = $state<Record<number, number>>(
        Object.fromEntries((seance?.notions ?? []).map((notion) => [
                notion.id_notion,
                coefficientNotion(seance?.evaluations_notions ?? [], notion.id_notion),
            ])),
    );
    let parcoursId = $state<number | null>(null);
    let enCours = $state(false);
    let erreurs = $state<Record<string, string>>({});

    const titrePage = enEdition ? 'Modifier la séance' : 'Planifier une séance';
    /* svelte-ignore state_referenced_locally */
    const urlRetour = seance ? show.url(seance.id_seance) : index.url();

    const matieresDisponibles = $derived(
        parcoursId
            ? matieres.filter((matiere) => matiere.parcours?.some((item) => item.id_parcours === parcoursId))
            : matieres,
    );
    const notionsDisponibles = $derived(
        matiereId ? notions.filter((notion) => notion.id_matiere === matiereId) : [],
    );
    const peutEnregistrer = $derived(
        !enCours && titre.trim() !== '' && dateDebut !== '' && apprenantIds.length > 0 && notionIds.length > 0,
    );

    /** Message d'erreur d'un champ, y compris celles de ses éléments (« apprenant_ids.0 »). */
    function erreur(champ: string): string | undefined {
        return erreurs[champ] ?? Object.entries(erreurs).find(([cle]) => cle.startsWith(`${champ}.`))?.[1];
    }

    function choisirParcours(event: Event) {
        parcoursId = Number((event.currentTarget as HTMLSelectElement).value) || null;

        if (matiereId && !matieresDisponibles.some((matiere) => matiere.id_matiere === matiereId)) {
            matiereId = null;
            notionIds = [];
        }
    }

    function choisirMatiere(event: Event) {
        matiereId = Number((event.currentTarget as HTMLSelectElement).value) || null;
        notionIds = [];
    }

    function basculer(liste: number[], id: number, coche: boolean): number[] {
        return coche ? [...liste, id] : liste.filter((element) => element !== id);
    }

    function basculerNotion(id: number, coche: boolean) {
        notionIds = basculer(notionIds, id, coche);

        if (coche) {
            coefficients = { ...coefficients, [id]: coefficients[id] ?? 1 };
        }
    }

    function enregistrer(event: SubmitEvent) {
        event.preventDefault();

        const donnees = {
            titre: titre.trim(),
            date_debut: dateDebut,
            duree: Number(duree),
            apprenant_ids: apprenantIds,
            matiere_id: matiereId,
            notion_ids: notionIds,
            coefficient_notions: Object.fromEntries(notionIds.map((id) => [id, coefficients[id] ?? 1])),
        };
        const options = {
            preserveScroll: true,
            onStart: () => {
                enCours = true;
                erreurs = {};
            },
            onError: (erreursServeur: Record<string, string>) => {
                erreurs = erreursServeur;
            },
            onFinish: () => {
                enCours = false;
            },
        };

        if (seance) {
            router.put(update.url(seance.id_seance), donnees, options);
        } else {
            router.post(store.url(), donnees, options);
        }
    }

    const classeCase = (coche: boolean) =>
        cn(
            'flex cursor-pointer items-center gap-3 rounded-lg border p-3 transition-colors',
            coche ? 'border-lb-primary bg-lb-primary-soft' : 'border-lb-divider hover:bg-lb-primary-soft/50',
        );
</script>

<AppHead title={titrePage} />

<PageSeances
    titre={titrePage}
    description={enEdition ? 'Les notes déjà saisies sont conservées.' : 'Choisissez la date, les apprenants et les notions à travailler.'}
    retour={{ href: urlRetour, libelle: enEdition ? 'Retour à la séance' : 'Toutes les séances' }}
>
    {#if apprenants.length === 0}
        <section class={cn(styles.carte, 'px-6 py-12 text-center')}>
            <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-lb-primary-soft text-lb-primary">
                <UsersRound class="size-6" />
            </div>
            <h2 class="mt-4 text-xl font-bold">Ajoutez un apprenant</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-lb-muted">
                Une séance doit être associée à au moins un apprenant.
            </p>
        </section>
    {:else}
        <form onsubmit={enregistrer} class={styles.carte} novalidate>
            <div class="grid gap-6 p-4 sm:p-6 md:p-8">
                <div class="grid gap-2">
                    <label for="titre" class="text-sm font-medium">Titre</label>
                    <input id="titre" bind:value={titre} maxlength={50} required placeholder="Ex. Révision des fractions" class={styles.champ} />
                    <InputError message={erreur('titre')} />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <label for="date_debut" class="text-sm font-medium">Date et heure</label>
                        <input id="date_debut" type="datetime-local" bind:value={dateDebut} required class={styles.champ} />
                        <InputError message={erreur('date_debut')} />
                    </div>
                    <div class="grid gap-2">
                        <label for="duree" class="text-sm font-medium">Durée (minutes)</label>
                        <input id="duree" type="number" min={1} max={600} step={5} bind:value={duree} required class={styles.champ} />
                        <InputError message={erreur('duree')} />
                    </div>
                </div>

                <fieldset class="grid gap-3">
                    <legend class="mb-3 flex items-center gap-2 text-sm font-medium">
                        <UsersRound class="size-4 text-lb-primary" />
                        Apprenants
                        <span class="font-normal text-lb-muted">({apprenantIds.length} sélectionné(s))</span>
                    </legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        {#each apprenants as apprenant (apprenant.id_appr)}
                            {@const coche = apprenantIds.includes(apprenant.id_appr)}
                            <label class={classeCase(coche)}>
                                <input
                                    type="checkbox"
                                    checked={coche}
                                    onchange={(event) => (apprenantIds = basculer(apprenantIds, apprenant.id_appr, event.currentTarget.checked))}
                                    class="size-4 shrink-0 accent-lb-primary"
                                />
                                <span class="min-w-0 truncate text-sm font-medium">{apprenant.prenom} {apprenant.nom}</span>
                                <span class="ml-auto shrink-0 text-xs text-lb-muted">{apprenant.niveau}</span>
                            </label>
                        {/each}
                    </div>
                    <InputError message={erreur('apprenant_ids')} />
                </fieldset>

                <div class="grid gap-5 sm:grid-cols-2">
                    {#if parcours.length > 0}
                        <div class="grid gap-2">
                            <label for="parcours" class="text-sm font-medium">Parcours <span class="font-normal text-lb-muted">(filtre)</span></label>
                            <div class="relative">
                                <Route class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-lb-muted" />
                                <select id="parcours" value={parcoursId ?? ''} onchange={choisirParcours} class="{styles.champ} pl-9">
                                    <option value="">Tous les parcours</option>
                                    {#each parcours as item (item.id_parcours)}
                                        <option value={item.id_parcours}>{item.nom} — {item.niveau}</option>
                                    {/each}
                                </select>
                            </div>
                        </div>
                    {/if}

                    <div class={cn('grid gap-2', parcours.length === 0 && 'sm:col-span-2')}>
                        <label for="matiere" class="text-sm font-medium">Matière</label>
                        {#if matieresDisponibles.length === 0}
                            <div class="rounded-lg bg-lb-warning-bg p-3 text-sm text-lb-warning">
                                Aucune matière disponible. Créez une matière avant de planifier la séance.
                            </div>
                        {:else}
                            <div class="relative">
                                <BookOpen class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-lb-muted" />
                                <select id="matiere" value={matiereId ?? ''} onchange={choisirMatiere} class="{styles.champ} pl-9" required>
                                    <option value="">Sélectionner une matière</option>
                                    {#each matieresDisponibles as matiere (matiere.id_matiere)}
                                        <option value={matiere.id_matiere}>{matiere.nom}</option>
                                    {/each}
                                </select>
                            </div>
                        {/if}
                        <InputError message={erreur('matiere_id')} />
                    </div>
                </div>

                {#if matiereId}
                    <fieldset class="grid gap-3">
                        <legend class="mb-3 flex items-center gap-2 text-sm font-medium">
                            <Lightbulb class="size-4 text-lb-primary" />
                            Notions à travailler
                            <span class="font-normal text-lb-muted">({notionIds.length} sélectionnée(s))</span>
                        </legend>
                        {#if notionsDisponibles.length === 0}
                            <p class="rounded-lg border border-lb-divider bg-lb-bg p-3 text-sm text-lb-muted">
                                Aucune notion disponible pour cette matière.
                            </p>
                        {:else}
                            <div class="grid gap-2 sm:grid-cols-2">
                                {#each notionsDisponibles as notion (notion.id_notion)}
                                    {@const coche = notionIds.includes(notion.id_notion)}
                                    <div class={cn(classeCase(coche), 'cursor-default flex-wrap')}>
                                        <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-3">
                                            <input
                                                type="checkbox"
                                                checked={coche}
                                                onchange={(event) => basculerNotion(notion.id_notion, event.currentTarget.checked)}
                                                class="size-4 shrink-0 accent-lb-primary"
                                            />
                                            <span class="truncate text-sm font-medium">{notion.nom}</span>
                                        </label>
                                        {#if coche}
                                            <label class="flex items-center gap-2 text-xs text-lb-muted">
                                                Coef.
                                                <input
                                                    type="number"
                                                    min={1}
                                                    max={10}
                                                    value={coefficients[notion.id_notion] ?? 1}
                                                    oninput={(event) => (coefficients = { ...coefficients, [notion.id_notion]: Number(event.currentTarget.value) })}
                                                    class="{styles.champ} h-8 w-16 px-2 text-center"
                                                    aria-label={`Coefficient pour ${notion.nom}`}
                                                />
                                            </label>
                                        {/if}
                                    </div>
                                {/each}
                            </div>
                        {/if}
                        <InputError message={erreur('notion_ids') ?? erreur('coefficient_notions')} />
                    </fieldset>
                {/if}
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-lb-divider px-4 py-4 sm:flex-row sm:justify-end sm:px-6 md:px-8">
                <Link href={urlRetour} class="{styles.lien} {styles.boutonSecondaire}">Annuler</Link>
                <Button type="submit" disabled={!peutEnregistrer} class={styles.boutonPrincipal}>
                    {enCours ? 'Enregistrement…' : enEdition ? 'Enregistrer les modifications' : 'Créer la séance'}
                </Button>
            </div>
        </form>
    {/if}
</PageSeances>
