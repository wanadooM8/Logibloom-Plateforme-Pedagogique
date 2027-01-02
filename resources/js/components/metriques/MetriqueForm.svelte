<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import Info from '@lucide/svelte/icons/info';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PageGabarit from '@/components/PageGabarit.svelte';
    import {
        PILIER_INDICATEUR,
        type Metrique,
        type OptionsFormulaireMetrique,
    } from '@/lib/metriques';
    import { styles } from '@/lib/styles';
    import { cn } from '@/lib/utils';
    import { index, store, update } from '@/routes/metriques';

    let {
        metrique,
        piliers,
        indicateurs,
        indicateursUtilises,
    }: OptionsFormulaireMetrique & { metrique?: Metrique } = $props();

    /* Valeurs initiales du formulaire : les props ne changent pas pendant la saisie. */
    /* svelte-ignore state_referenced_locally */
    const enEdition = metrique !== undefined;
    /* svelte-ignore state_referenced_locally */
    let nom = $state(metrique?.nom ?? '');
    /* svelte-ignore state_referenced_locally */
    let description = $state(metrique?.description ?? '');
    /* svelte-ignore state_referenced_locally */
    let pilier = $state(metrique?.pilier_cognitif ?? '');
    /* svelte-ignore state_referenced_locally */
    let indicateur = $state(metrique?.indicateur ?? '');
    let enCours = $state(false);
    let erreurs = $state<Record<string, string>>({});

    const titrePage = enEdition ? 'Modifier la métrique' : 'Ajouter une métrique';
    const peutEnregistrer = $derived(!enCours && nom.trim() !== '' && pilier !== '');

    function choisirIndicateur(valeur: string) {
        indicateur = valeur;

        // Un indicateur sert à un calcul de métacognition.
        if (valeur) {
            pilier = PILIER_INDICATEUR;
        }
    }

    function enregistrer(event: SubmitEvent) {
        event.preventDefault();

        const donnees = {
            nom: nom.trim(),
            description: description.trim() || null,
            pilier_cognitif: pilier,
            indicateur: indicateur || null,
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

        if (metrique) {
            router.put(update.url(metrique.id_metrique), donnees, options);
        } else {
            router.post(store.url(), donnees, options);
        }
    }
</script>

<AppHead title={titrePage} />

<PageGabarit
    titre={titrePage}
    description="Une métrique mesure un aspect cognitif pendant la séance. Elle appartient à un seul pilier."
    retour={{ href: index.url(), libelle: 'Retour aux métriques' }}
>
    <form onsubmit={enregistrer} class={cn(styles.carte, 'max-w-3xl')} novalidate>
        <div class="grid gap-6 p-4 sm:p-6 md:p-8">
            <div class="grid gap-2">
                <label for="nom" class="text-sm font-semibold">Nom</label>
                <input
                    id="nom"
                    bind:value={nom}
                    maxlength={50}
                    required
                    placeholder="Ex. : Concentration soutenue"
                    class={styles.champ}
                    aria-invalid={erreurs.nom ? 'true' : undefined}
                />
                <InputError message={erreurs.nom} />
            </div>

            <div class="grid gap-2">
                <label for="description" class="text-sm font-semibold">
                    Description <span class="font-normal text-lb-muted">(facultative)</span>
                </label>
                <textarea
                    id="description"
                    bind:value={description}
                    maxlength={150}
                    rows={3}
                    placeholder="Ce que la métrique observe chez l’apprenant"
                    class="{styles.champ} h-auto py-2"
                ></textarea>
                <p class="text-right text-xs text-lb-muted">{description.length} / 150</p>
                <InputError message={erreurs.description} />
            </div>

            <fieldset class="grid gap-2">
                <legend class="mb-2 text-sm font-semibold">Pilier cognitif</legend>
                <div class="flex flex-wrap gap-2">
                    {#each piliers as option (option)}
                        {@const verrouille = indicateur !== '' && option !== PILIER_INDICATEUR}
                        <label
                            class={cn(
                                styles.pastille,
                                'cursor-pointer has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-lb-focus',
                                pilier === option ? styles.pastilleActive : styles.pastilleInactive,
                                verrouille && 'cursor-not-allowed opacity-50',
                            )}
                        >
                            <input
                                type="radio"
                                name="pilier_cognitif"
                                value={option}
                                bind:group={pilier}
                                disabled={verrouille}
                                class="sr-only"
                            />
                            {option}
                        </label>
                    {/each}
                </div>
                <InputError message={erreurs.pilier_cognitif} />
            </fieldset>

            <div class="grid gap-2">
                <label for="indicateur" class="text-sm font-semibold">
                    Sert à un calcul <span class="font-normal text-lb-muted">(facultatif)</span>
                </label>
                <select
                    id="indicateur"
                    class={styles.champ}
                    value={indicateur}
                    onchange={(event) => choisirIndicateur(event.currentTarget.value)}
                >
                    <option value="">Non, elle compte dans le score du pilier</option>
                    {#each indicateurs as option (option.valeur)}
                        {@const pris = indicateursUtilises.includes(option.valeur)}
                        <option value={option.valeur} disabled={pris}>
                            {option.libelle}{pris ? ' (déjà utilisé)' : ''}
                        </option>
                    {/each}
                </select>
                <p class="flex items-start gap-2 text-xs text-lb-muted">
                    <Info class="mt-0.5 size-3.5 shrink-0" />
                    Une métrique qui sert au calibrage, au TAS ou au TLB est rangée en Métacognition et ne compte pas
                    dans le score du pilier. Chaque calcul n’utilise qu’une de vos métriques.
                </p>
                <InputError message={erreurs.indicateur} />
            </div>

            {#if metrique?.evaluations_count}
                <p class="rounded-lg bg-lb-warning-bg p-3 text-sm text-lb-warning">
                    Cette métrique a déjà été évaluée {metrique.evaluations_count} fois : les changements s’appliquent
                    aussi aux séances passées.
                </p>
            {/if}
        </div>

        <div
            class="flex flex-col-reverse gap-2 border-t border-lb-divider px-4 py-4 sm:flex-row sm:justify-end sm:px-6 md:px-8"
        >
            <Link href={index.url()} class="{styles.lien} {styles.boutonTexte}">Annuler</Link>
            <button
                type="submit"
                disabled={!peutEnregistrer}
                class="{styles.lien} {styles.boutonPrincipal} disabled:cursor-not-allowed disabled:opacity-50"
            >
                {enCours ? 'Enregistrement…' : enEdition ? 'Enregistrer les modifications' : 'Créer la métrique'}
            </button>
        </div>
    </form>
</PageGabarit>
