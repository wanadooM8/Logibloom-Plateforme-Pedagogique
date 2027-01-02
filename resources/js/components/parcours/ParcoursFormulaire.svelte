<script lang="ts">
    import BookOpen from '@lucide/svelte/icons/book-open';
    import ChevronDown from '@lucide/svelte/icons/chevron-down';
    import Info from '@lucide/svelte/icons/info';
    import Plus from '@lucide/svelte/icons/plus';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import X from '@lucide/svelte/icons/x';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
    } from '@/components/ui/dialog';
    import type {
        EffectifsParcours,
        MatiereParcours,
    } from '@/lib/parcours';
    import { selectionnerMatieres } from '@/lib/parcours';
    import { styles } from '@/lib/styles';
    import { cn } from '@/lib/utils';

    let {
        mode,
        matieresDisponibles,
        niveaux = [],
        nom = $bindable(),
        niveau = $bindable(),
        description = $bindable(),
        matiereIdsSelectionnees = $bindable(),
        coefficients = $bindable(),
        erreurs = {},
        effectifs,
    }: {
        mode: 'creation' | 'edition';
        matieresDisponibles: MatiereParcours[];
        niveaux?: string[];
        nom: string;
        niveau: string;
        description: string;
        matiereIdsSelectionnees: number[];
        coefficients: Record<number, number>;
        erreurs?: Record<string, string>;
        effectifs?: EffectifsParcours;
    } = $props();

    let dialogueAjoutOuvert = $state(false);
    let matiereAajouter = $state('');
    let niveauAutre = $state(false);
    let matieresOuvertes = $state<Record<number, boolean>>({});

    const matieresSelectionnees = $derived(
        selectionnerMatieres(matieresDisponibles, matiereIdsSelectionnees),
    );
    const matieresNonSelectionnees = $derived(
        matieresDisponibles.filter(
            (matiere) => !matiereIdsSelectionnees.includes(matiere.id_matiere),
        ),
    );

    function ouvrirDialogueAjout() {
        matiereAajouter = '';
        dialogueAjoutOuvert = true;
    }

    function ajouterMatiere() {
        const idMatiere = Number(matiereAajouter);

        if (
            !Number.isInteger(idMatiere) ||
            matiereIdsSelectionnees.includes(idMatiere) ||
            !matieresNonSelectionnees.some(
                (matiere) => matiere.id_matiere === idMatiere,
            )
        ) {
            return;
        }

        matiereIdsSelectionnees = [...matiereIdsSelectionnees, idMatiere];
        matiereAajouter = '';
        dialogueAjoutOuvert = false;
    }

    function retirerMatiere(idMatiere: number) {
        matiereIdsSelectionnees = matiereIdsSelectionnees.filter(
            (id) => id !== idMatiere,
        );
    }

    function basculerMatiere(idMatiere: number) {
        matieresOuvertes = {
            ...matieresOuvertes,
            [idMatiere]: !(matieresOuvertes[idMatiere] ?? true),
        };
    }

    function choisirNiveau(event: Event) {
        const valeur = (event.currentTarget as HTMLSelectElement).value;
        niveauAutre = valeur === '__autre__';
        niveau = niveauAutre ? '' : valeur;
    }

    function erreur(champ: string): string | undefined {
        return (
            erreurs[champ] ??
            Object.entries(erreurs).find(([cle]) =>
                cle.startsWith(`${champ}.`),
            )?.[1]
        );
    }
</script>

<p class="text-xs text-lb-muted">
    Tous les champs sont obligatoires, sauf ceux marqués facultatif.
</p>

{#if Object.keys(erreurs).length > 0}
    <div
        class="rounded-lg border border-lb-error bg-lb-error-bg px-4 py-3 text-sm text-lb-error"
        role="alert"
    >
        {#each Object.values(erreurs) as message (message)}
            <p>{message}</p>
        {/each}
    </div>
{/if}

<div
    class="grid items-start gap-5 md:grid-cols-[minmax(0,1.7fr)_minmax(12rem,1fr)]"
>
    <section class={cn(styles.carte, 'min-w-0 p-4 sm:p-6')}>
        <header
            class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between"
        >
            <div>
                <h2 class="text-xl font-semibold">Matières et notions</h2>
                <p class="mt-1 max-w-2xl text-sm text-lb-muted">
                    Ajoutez les matières du parcours. Leurs notions de la
                    bibliothèque sont proposées automatiquement ; le coefficient
                    d'une notion est partagé partout où elle est utilisée.
                </p>
            </div>

            {#if mode === 'edition' ||
            (matieresSelectionnees.length > 0 &&
                matieresNonSelectionnees.length > 0)}
                <Button
                    type="button"
                    variant="outline"
                    class={cn(styles.boutonSecondaire, 'h-10 shrink-0 px-4')}
                    onclick={ouvrirDialogueAjout}
                >
                    <Plus class="size-4" />
                    Ajouter une matière
                </Button>
            {/if}
        </header>

        {#if effectifs}
            <div
                class="mb-5 flex items-start gap-3 rounded-lg border border-lb-info bg-lb-info-bg p-3 text-sm text-lb-info"
            >
                <Info class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                <div>
                    <p class="font-semibold">
                        {effectifs.total} apprenant{effectifs.total === 1 ? '' : 's'}
                        suivent ou suivront ce parcours
                    </p>
                    <p class="mt-0.5">
                        Retirer une matière du parcours ne supprime pas les
                        inscriptions ni les notes déjà saisies.
                    </p>
                </div>
            </div>
        {/if}

        {#if matieresSelectionnees.length === 0}
            <div
                class="flex min-h-52 flex-col items-center justify-center rounded-lg border border-dashed border-lb-border px-4 py-8 text-center"
            >
                <BookOpen class="size-6 text-lb-primary" aria-hidden="true" />
                <h3 class="mt-3 font-semibold">
                    {mode === 'creation'
                        ? "Aucune matière pour l'instant"
                        : "Aucune matière n'est associée à ce parcours"}
                </h3>
                {#if mode === 'creation'}
                    <p class="mt-1 text-sm text-lb-muted">
                        Exemple pour une 6e : Mathématiques, Français, SVT.
                    </p>
                {/if}
                {#if matieresDisponibles.length === 0}
                    <p class="mt-2 text-xs text-lb-muted">
                        Aucune matière n'est disponible. Créez d'abord une
                        matière pour pouvoir l'ajouter ici.
                    </p>
                {:else}
                    <div class="mt-4">
                        <Button
                            type="button"
                            variant="default"
                            class={cn(styles.boutonPrincipal, 'h-10 px-4')}
                            onclick={ouvrirDialogueAjout}
                        >
                            <Plus class="size-4" />
                            Ajouter une matière
                        </Button>
                    </div>
                {/if}
            </div>
        {:else}
            <div class="space-y-3">
                {#each matieresSelectionnees as matiere (matiere.id_matiere)}
                    {@const notions = matiere.notions ?? []}
                    {@const ouverte = matieresOuvertes[matiere.id_matiere] ?? true}
                    <section class={cn(styles.carte, 'overflow-hidden')}>
                        <div
                            class="flex items-center justify-between gap-3 border-b border-lb-divider bg-lb-bg px-4 py-3"
                        >
                            <button
                                type="button"
                                class="flex min-w-0 flex-1 items-center gap-2 text-left"
                                aria-expanded={ouverte}
                                aria-controls={`notions-${matiere.id_matiere}`}
                                onclick={() =>
                                    basculerMatiere(matiere.id_matiere)}
                            >
                                <ChevronDown
                                    class={cn(
                                        'size-4 shrink-0 transition-transform',
                                        !ouverte && '-rotate-90',
                                    )}
                                    aria-hidden="true"
                                />
                                <span class="min-w-0">
                                    <span class="block font-semibold">
                                        {matiere.nom}
                                    </span>
                                    <span class="block text-xs text-lb-muted">
                                        {notions.length} notion{notions.length === 1 ? '' : 's'}
                                    </span>
                                </span>
                            </button>
                            <button
                                type="button"
                                class={cn(
                                    styles.boutonIcone,
                                    'shrink-0 text-lb-error hover:bg-lb-error-bg hover:text-lb-error',
                                )}
                                aria-label={`Retirer ${matiere.nom} du parcours`}
                                onclick={() =>
                                    retirerMatiere(matiere.id_matiere)}
                            >
                                <Trash2 class="size-4" />
                            </button>
                        </div>

                        {#if ouverte}
                            <div id={`notions-${matiere.id_matiere}`}>
                                {#if notions.length > 0}
                                    <div
                                        class="hidden grid-cols-[minmax(0,1fr)_8rem] gap-3 border-b border-lb-divider px-4 py-2 text-xs font-semibold text-lb-muted sm:grid"
                                    >
                                        <span>Notion</span>
                                        <span>Coefficient (1 à 10)</span>
                                    </div>
                                    <ul class="divide-y divide-lb-divider">
                                        {#each notions as notion (notion.id_notion)}
                                            <li
                                                class="grid grid-cols-[minmax(0,1fr)_5rem] items-center gap-3 px-4 py-3 sm:grid-cols-[minmax(0,1fr)_8rem]"
                                            >
                                                <div class="flex min-w-0 items-start gap-3">
                                                    <BookOpen
                                                        class="mt-0.5 size-4 shrink-0 text-lb-muted"
                                                        aria-hidden="true"
                                                    />
                                                    <div class="min-w-0">
                                                        <p class="font-medium">
                                                            {notion.nom}
                                                        </p>
                                                        {#if notion.description}
                                                            <p class="text-xs text-lb-muted">
                                                                {notion.description}
                                                            </p>
                                                        {/if}
                                                    </div>
                                                </div>
                                                <div>
                                                    <label
                                                        class="sr-only"
                                                        for={`coefficient-${notion.id_notion}`}
                                                    >
                                                        Coefficient de {notion.nom}
                                                    </label>
                                                    <input
                                                        id={`coefficient-${notion.id_notion}`}
                                                        type="number"
                                                        min="1"
                                                        max="10"
                                                        required
                                                        bind:value={coefficients[notion.id_notion]}
                                                        class={cn(
                                                            styles.champ,
                                                            'h-10 px-3 tabular-nums',
                                                        )}
                                                        aria-invalid={Boolean(erreur('notions'))}
                                                    />
                                                </div>
                                            </li>
                                        {/each}
                                    </ul>
                                {:else}
                                    <p class="px-4 py-6 text-sm text-lb-muted">
                                        Aucune notion dans cette matière pour le
                                        moment.
                                    </p>
                                {/if}
                            </div>
                        {/if}
                    </section>
                {/each}
            </div>
        {/if}

        <InputError message={erreur('matiere_ids')} />
    </section>

    <aside class={cn(styles.carte, 'p-4 sm:p-6')}>
        <h2 class="text-xl font-semibold">Réglages</h2>

        <div class="mt-5 grid gap-4">
            <div class="grid gap-1.5">
                <label for="nom" class="text-sm font-semibold">
                    Nom du parcours
                </label>
                <p class="text-xs text-lb-muted">
                    Il apparaît dans la liste des parcours et sur la fiche des
                    apprenants.
                </p>
                <input
                    id="nom"
                    bind:value={nom}
                    maxlength="50"
                    required
                    placeholder={mode === 'creation'
                        ? 'Ex. : 6e, Remise à niveau CM2'
                        : undefined}
                    class={styles.champ}
                    aria-invalid={Boolean(erreur('nom'))}
                />
                <InputError message={erreur('nom')} />
            </div>

            <div class="grid gap-1.5">
                <label for="niveau" class="text-sm font-semibold">
                    Niveau scolaire
                </label>
                <p class="text-xs text-lb-muted">
                    Sert à proposer ce parcours à l'inscription des élèves de ce
                    niveau.
                </p>
                {#if mode === 'creation'}
                    <select
                        id="niveau"
                        value={niveauAutre ? '__autre__' : niveau}
                        required
                        class={styles.champ}
                        aria-invalid={Boolean(erreur('niveau'))}
                        onchange={choisirNiveau}
                    >
                        <option value="">Choisissez un niveau</option>
                        {#each niveaux as option (option)}
                            <option value={option}>{option}</option>
                        {/each}
                        <option value="__autre__">Autre niveau…</option>
                    </select>
                    {#if niveauAutre}
                        <input
                            bind:value={niveau}
                            maxlength="15"
                            required
                            placeholder="Précisez le niveau"
                            class={styles.champ}
                            aria-label="Niveau scolaire personnalisé"
                            aria-invalid={Boolean(erreur('niveau'))}
                        />
                    {/if}
                {:else}
                    <input
                        id="niveau"
                        bind:value={niveau}
                        maxlength="15"
                        required
                        class={styles.champ}
                        aria-invalid={Boolean(erreur('niveau'))}
                    />
                {/if}
                <InputError message={erreur('niveau')} />
            </div>

            <div class="grid gap-1.5">
                <label for="description" class="text-sm font-semibold">
                    Description
                    <span class="font-normal text-lb-muted">(facultatif)</span>
                </label>
                <textarea
                    id="description"
                    bind:value={description}
                    maxlength="150"
                    rows="4"
                    class={cn(styles.champ, 'h-auto py-2')}
                ></textarea>
                <InputError message={erreur('description')} />
            </div>
        </div>

        {#if effectifs}
            <section class="mt-6 border-t border-lb-divider pt-5">
                <h3 class="font-semibold">Apprenants par statut</h3>
                <dl class="mt-3 grid gap-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-lb-muted">En cours</dt>
                        <dd class="font-medium tabular-nums">
                            {effectifs.en_cours}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-lb-muted">À venir</dt>
                        <dd class="font-medium tabular-nums">
                            {effectifs.a_venir}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-lb-muted">Terminés</dt>
                        <dd class="font-medium tabular-nums">
                            {effectifs.termines}
                        </dd>
                    </div>
                </dl>
                <p class="mt-3 text-xs text-lb-muted">
                    Le début et la fin sont propres à chaque apprenant ; ils se
                    règlent depuis sa fiche.
                </p>
            </section>
        {:else}
            <div
                class="mt-5 flex items-start gap-2 rounded-lg border border-lb-info bg-lb-info-bg p-3 text-sm text-lb-info"
            >
                <Info class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                <p>
                    Les matières disponibles dépendent de votre bibliothèque.
                    Vous pourrez modifier ce parcours plus tard.
                </p>
            </div>
        {/if}
    </aside>
</div>

<Dialog bind:open={dialogueAjoutOuvert}>
    <DialogContent
        ariaLabel="Ajouter une matière"
        class="max-w-[30.5rem] overflow-hidden rounded-xl border-lb-divider bg-lb-surface p-0 text-lb-text shadow-xl"
    >
        <header
            class="flex items-start justify-between gap-4 border-b border-lb-divider px-5 py-5 sm:px-6"
        >
            <div>
                <DialogTitle>
                    <span class="text-lb-text">Ajouter une matière</span>
                </DialogTitle>
                <DialogDescription>
                    <span class="mt-2 block text-sm text-lb-muted">
                        Au parcours {nom.trim() || 'ce parcours'}. Vous pourrez
                        choisir ses notions lorsque la bibliothèque sera
                        intégrée.
                    </span>
                </DialogDescription>
            </div>
            <button
                type="button"
                class={cn(styles.boutonIcone, 'size-9 shrink-0')}
                aria-label="Fermer la fenêtre"
                onclick={() => (dialogueAjoutOuvert = false)}
            >
                <X class="size-4" aria-hidden="true" />
            </button>
        </header>

        <div class="space-y-5 px-5 py-5 sm:px-6">
            {#if matieresNonSelectionnees.length > 0}
                <div class="grid gap-2">
                    <label
                        for="matiere-a-ajouter"
                        class="text-sm font-semibold"
                    >
                        Matière
                    </label>
                    <p class="text-sm text-lb-muted">
                        Sélectionnez une matière de votre bibliothèque.
                    </p>
                    <select
                        id="matiere-a-ajouter"
                        bind:value={matiereAajouter}
                        class={styles.champ}
                    >
                        <option value="">Choisir une matière</option>
                        {#each matieresNonSelectionnees as matiere (matiere.id_matiere)}
                            <option value={matiere.id_matiere}>
                                {matiere.nom}
                            </option>
                        {/each}
                    </select>
                </div>
                <div
                    class="flex items-start gap-3 rounded-lg border border-lb-divider bg-lb-bg p-3"
                >
                    <input
                        id="ouvrir-bibliotheque-notions"
                        type="checkbox"
                        disabled
                        class="mt-0.5 size-4 rounded border-lb-border accent-lb-primary"
                    />
                    <div class="grid gap-1">
                        <label
                            for="ouvrir-bibliotheque-notions"
                            class="text-sm font-medium"
                        >
                            Ouvrir la bibliothèque pour choisir ses notions
                        </label>
                        <p class="text-xs text-lb-muted">
                            La sélection des notions sera disponible après
                            l'intégration de la bibliothèque.
                        </p>
                    </div>
                </div>
            {:else}
                <p
                    class="rounded-lg border border-lb-info bg-lb-info-bg p-3 text-sm text-lb-info"
                >
                    Toutes les matières de votre bibliothèque sont déjà
                    associées à ce parcours.
                </p>
            {/if}
        </div>

        <DialogFooter>
            <div
                class="flex w-full flex-col-reverse gap-2 border-t border-lb-divider px-5 py-4 sm:flex-row sm:justify-end sm:px-6"
            >
                <Button
                    type="button"
                    variant="outline"
                    class={cn(styles.boutonSecondaire, 'h-10 px-4')}
                    onclick={() => (dialogueAjoutOuvert = false)}
                >
                    Annuler
                </Button>
                <Button
                    type="button"
                    class={cn(styles.boutonPrincipal, 'h-10 px-4')}
                    disabled={
                        !matiereAajouter ||
                        matieresNonSelectionnees.length === 0
                    }
                    onclick={ajouterMatiere}
                >
                    Ajouter la matière
                </Button>
            </div>
        </DialogFooter>
    </DialogContent>
</Dialog>
