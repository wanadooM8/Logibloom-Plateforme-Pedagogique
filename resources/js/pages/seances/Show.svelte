<script module lang="ts">
    import { nomsApprenants, type SeanceDetail } from '@/lib/seances';
    import { index, show as showRoute } from '@/routes/seances';

    // Fonction : le fil d'Ariane reprend le nom des apprenants de la séance affichée.
    export const layout = (props: { seance: SeanceDetail }) => ({
        breadcrumbs: [
            { title: 'Séances', href: index() },
            {
                title: `Séance de ${nomsApprenants(props.seance.apprenants)}`,
                href: showRoute(props.seance.id_seance),
            },
        ],
    });
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import AlertTriangle from '@lucide/svelte/icons/alert-triangle';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import CircleCheck from '@lucide/svelte/icons/circle-check';
    import CircleX from '@lucide/svelte/icons/circle-x';
    import ClipboardPen from '@lucide/svelte/icons/clipboard-pen';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import PageSeances from '@/components/seances/PageSeances.svelte';
    import StatutBadge from '@/components/seances/StatutBadge.svelte';
    import {
        acquisition,
        coefficientNotion,
        dateSeance,
        formaterDateLongue,
        formaterDuree,
        formaterHeure,
        formaterNote,
        matieresSeance,
        nomApprenant,
        styles,
        surVingt,
        type Acquisition,
        type EtatSeance,
    } from '@/lib/seances';
    import { cn } from '@/lib/utils';
    import { destroy, edit } from '@/routes/seances';

    let { seance }: { seance: SeanceDetail } = $props();

    const date = $derived(dateSeance(seance));
    const matieres = $derived(matieresSeance(seance));
    const parcours = $derived([
        ...new Map(
            matieres
                .flatMap((matiere) => matiere.parcours ?? [])
                .map((item) => [item.id_parcours, item]),
        ).values(),
    ]);
    const libelleParcours = $derived(
        `${parcours.length ? `Parcours ${parcours.map((item) => item.niveau).join(', ')} : ` : ''}${matieres.map((matiere) => matiere.nom).join(', ') || 'matière non renseignée'}`,
    );
    const titre = $derived(`Séance de ${nomsApprenants(seance.apprenants)}`);
    const aDesNotes = $derived(
        seance.evaluations_notions.some((evaluation) => evaluation.note !== null),
    );

    const etapes: EtatSeance[] = ['prevue', 'a_evaluer', 'terminee'];
    const rang = $derived(etapes.indexOf(seance.etat));

    const messages: Record<EtatSeance, string> = {
        prevue: 'La séance est dans le calendrier. Elle n’a pas encore eu lieu.',
        a_evaluer:
            'La séance a eu lieu : il reste à faire le bilan (notes des notions et métriques).',
        terminee:
            'Le bilan est enregistré. Les graphiques de l’élève sont à jour.',
    };

    /** Notes d'un apprenant regroupées par matière, avec la moyenne pondérée par les coefficients. */
    function notesParMatiere(idApprenant: number) {
        return matieres.map((matiere) => {
            const lignes = seance.notions
                .filter((notion) => notion.id_matiere === matiere.id_matiere)
                .map((notion) => {
                    const evaluation = seance.evaluations_notions.find(
                        (item) =>
                            item.id_appr === idApprenant &&
                            item.id_notion === notion.id_notion,
                    );

                    return {
                        notion,
                        coef:
                            evaluation?.coef ??
                            coefficientNotion(seance.evaluations_notions, notion.id_notion),
                        note:
                            evaluation?.note != null
                                ? surVingt(evaluation.note, evaluation.max_note)
                                : null,
                        acquisition: acquisition(
                            evaluation?.note ?? null,
                            evaluation?.max_note ?? '20',
                        ),
                    };
                });
            const notees = lignes.filter((ligne) => ligne.note !== null);
            const poids = notees.reduce((somme, ligne) => somme + ligne.coef, 0);

            return {
                matiere,
                lignes,
                notees: notees.length,
                moyenne: poids
                    ? notees.reduce(
                          (somme, ligne) => somme + (ligne.note ?? 0) * ligne.coef,
                          0,
                      ) / poids
                    : null,
            };
        });
    }

    const pastillesAcquisition: Record<
        Acquisition,
        { libelle: string; classe: string; icone: typeof CircleCheck }
    > = {
        acquise: {
            libelle: 'Acquise',
            classe: 'border-lb-success bg-lb-success-bg text-lb-success',
            icone: CircleCheck,
        },
        en_cours: {
            libelle: 'En cours',
            classe: 'border-lb-warning bg-lb-warning-bg text-lb-warning',
            icone: CircleCheck,
        },
        non_acquise: {
            libelle: 'Non acquise',
            classe: 'border-lb-error bg-lb-error-bg text-lb-error',
            icone: AlertTriangle,
        },
        non_travaillee: {
            libelle: 'Non travaillée',
            classe: 'border-lb-border bg-lb-surface text-lb-text',
            icone: CircleX,
        },
    };

    function supprimer() {
        if (
            window.confirm(
                `Supprimer la séance du ${formaterDateLongue(date)} ? Les évaluations associées seront aussi supprimées.`,
            )
        ) {
            router.delete(destroy.url(seance.id_seance));
        }
    }
</script>

<AppHead title={titre} />

<PageSeances {titre} retour={{ href: index.url(), libelle: 'Retour aux séances' }}>
    {#snippet entete()}
        <p class="mt-1 text-sm text-lb-muted">
            {formaterDateLongue(date)} · {formaterHeure(date)} · {formaterDuree(seance.duree)} · {libelleParcours}
        </p>
        <p class="mt-1 text-sm font-medium">{seance.titre}</p>
    {/snippet}

    {#snippet actions()}
        <button
            type="button"
            onclick={supprimer}
            class="{styles.lien} h-11 {styles.boutonDanger}"
        >
            <Trash2 class="size-4" />
            Supprimer
        </button>
        <Link
            href={edit.url(seance.id_seance)}
            class="{styles.lien} h-11 px-5 {seance.etat === 'prevue'
                ? styles.boutonPrincipal
                : styles.boutonSecondaire}"
        >
            <Pencil class="size-4" />
            {seance.etat === 'terminee' ? 'Corriger la séance' : 'Modifier la séance'}
        </Link>
    {/snippet}

    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:gap-4">
        <ol class="flex flex-wrap items-center gap-2" aria-label="Cycle de la séance">
            {#each etapes as etape, position (etape)}
                <li class="flex items-center gap-2" aria-current={position === rang ? 'step' : undefined}>
                    <StatutBadge etat={etape} neutre={position !== rang} class="px-3 py-1 text-sm" />
                    {#if position < etapes.length - 1}
                        <ChevronRight class="size-4 text-lb-muted" aria-hidden="true" />
                    {/if}
                </li>
            {/each}
        </ol>
        <p class="text-sm text-lb-muted">{messages[seance.etat]}</p>
    </div>

    {#if seance.etat !== 'prevue' && (aDesNotes || seance.metriques_count > 0)}
        <!-- Bilan (terminé ou en cours de saisie) -->
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
            <section class={cn(styles.carte, 'p-4 sm:p-6')}>
                <h2 class="text-xl font-semibold">Notes par matière</h2>
                <p class="mt-1 text-sm text-lb-muted">
                    Moyenne pondérée par les coefficients des notions travaillées.
                </p>

                {#each seance.apprenants as apprenant (apprenant.id_appr)}
                    {#if seance.apprenants.length > 1}
                        <h3 class="mt-5 font-semibold">{nomApprenant(apprenant)}</h3>
                    {/if}
                    {#each notesParMatiere(apprenant.id_appr) as bloc (bloc.matiere.id_matiere)}
                        <article class="mt-4 rounded-lg border border-lb-divider">
                            <header class="flex items-start justify-between gap-3 border-b border-lb-divider p-4">
                                <div>
                                    <h4 class="text-lg font-medium">{bloc.matiere.nom}</h4>
                                    <p class="text-xs text-lb-muted">
                                        Moyenne calculée sur {bloc.notees} notion{bloc.notees > 1 ? 's' : ''} sur {bloc.lignes.length}
                                    </p>
                                </div>
                                <p class="shrink-0 text-xl font-bold text-lb-primary sm:text-2xl">
                                    {bloc.moyenne === null ? '–' : `${formaterNote(bloc.moyenne)} / 20`}
                                </p>
                            </header>
                            <ul class="divide-y divide-lb-divider">
                                {#each bloc.lignes as ligne (ligne.notion.id_notion)}
                                    {@const pastille = pastillesAcquisition[ligne.acquisition]}
                                    <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1 p-4 sm:grid-cols-[minmax(0,1fr)_6rem_auto]">
                                        <div class="min-w-0">
                                            <p class="font-semibold">{ligne.notion.nom}</p>
                                            <p class="text-xs text-lb-muted">Coefficient {ligne.coef}</p>
                                        </div>
                                        <p class={cn('text-sm', ligne.note === null ? 'text-lb-muted' : 'font-semibold')}>
                                            {ligne.note === null ? 'Pas de note' : `${formaterNote(ligne.note)} / 20`}
                                        </p>
                                        <span
                                            class={cn(
                                                'col-start-2 row-span-2 row-start-1 inline-flex items-center gap-1.5 justify-self-end rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap sm:col-start-auto sm:row-span-1 sm:row-start-auto',
                                                pastille.classe,
                                            )}
                                        >
                                            <pastille.icone class="size-3.5" />
                                            {pastille.libelle}
                                        </span>
                                    </li>
                                {/each}
                            </ul>
                        </article>
                    {/each}
                {/each}
            </section>

            <section class={cn(styles.carte, 'p-4 sm:p-6')}>
                <h2 class="text-xl font-semibold">Métacognition</h2>
                <p class="mt-1 text-sm text-lb-muted">
                    Mesurée pour toute la séance, toutes matières confondues.
                </p>
                {#if seance.evaluations_metriques.length}
                    {#each seance.apprenants as apprenant (apprenant.id_appr)}
                        {@const metriques = seance.evaluations_metriques.filter((item) => item.id_appr === apprenant.id_appr)}
                        {#if metriques.length}
                            {#if seance.apprenants.length > 1}
                                <h3 class="mt-5 font-semibold">{nomApprenant(apprenant)}</h3>
                            {/if}
                            <dl class="mt-3 divide-y divide-lb-divider border-t border-lb-divider">
                                {#each metriques as evaluation (evaluation.id_metrique)}
                                    <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-4 py-3 text-sm">
                                        <dt class="text-lb-muted">{evaluation.metrique.nom}</dt>
                                        <dd class="font-semibold">
                                            {evaluation.note === null
                                                ? 'Non mesurée'
                                                : `${formaterNote(Number(evaluation.note))} sur ${formaterNote(Number(evaluation.max_note))}`}
                                        </dd>
                                    </div>
                                {/each}
                            </dl>
                        {/if}
                    {/each}
                {:else}
                    <p class="mt-4 text-sm text-lb-muted">Aucune métrique saisie pour le moment.</p>
                {/if}
            </section>
        </div>
    {:else}
        <!-- Séance prévue ou sans bilan : ce qui est prévu -->
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
            <section class={cn(styles.carte, 'p-4 sm:p-6')}>
                <h2 class="text-xl font-semibold">Ce qui est prévu</h2>
                <dl class="mt-4 grid gap-y-3 text-sm sm:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)] sm:gap-x-4">
                    <dt class="text-lb-muted">Apprenant{seance.apprenants.length > 1 ? 's' : ''}</dt>
                    <dd class="-mt-2 font-medium text-lb-primary underline underline-offset-2 sm:mt-0">
                        {nomsApprenants(seance.apprenants)}
                    </dd>
                    <dt class="text-lb-muted">Date</dt>
                    <dd class="-mt-2 sm:mt-0">{formaterDateLongue(date)}</dd>
                    <dt class="text-lb-muted">Heure</dt>
                    <dd class="-mt-2 sm:mt-0">{formaterHeure(date)}</dd>
                    <dt class="text-lb-muted">Durée</dt>
                    <dd class="-mt-2 sm:mt-0">{formaterDuree(seance.duree)}</dd>
                    <dt class="text-lb-muted">Parcours</dt>
                    <dd class="-mt-2 sm:mt-0">
                        {matieres.map((matiere) => matiere.nom).join(', ') || 'Non renseigné'}
                    </dd>
                </dl>
            </section>

            <section class={cn(styles.carte, 'p-4 sm:p-6')}>
                <h2 class="text-xl font-semibold">Notions à travailler</h2>
                <p class="mt-1 text-sm text-lb-muted">
                    Regroupées par matière{parcours.length ? ` du parcours ${parcours.map((item) => item.niveau).join(', ')}` : ''}. Chaque notion garde le coefficient fixé pour cette séance.
                </p>
                {#each matieres as matiere (matiere.id_matiere)}
                    <h3 class="mt-5 text-lg font-medium">{matiere.nom}</h3>
                    <ul class="divide-y divide-lb-divider">
                        {#each seance.notions.filter((notion) => notion.id_matiere === matiere.id_matiere) as notion (notion.id_notion)}
                            <li class="flex items-center justify-between gap-3 py-3">
                                <span class="min-w-0 font-semibold">{notion.nom}</span>
                                <span class="shrink-0 rounded-full border border-lb-border px-3 py-1 text-xs font-semibold">
                                    Coefficient {coefficientNotion(seance.evaluations_notions, notion.id_notion)}
                                </span>
                            </li>
                        {/each}
                    </ul>
                {:else}
                    <p class="mt-4 text-sm text-lb-muted">Aucune notion associée.</p>
                {/each}
            </section>
        </div>

        <aside
            class={cn(
                'flex items-start gap-3 rounded-xl border-2 p-4 text-sm',
                seance.etat === 'prevue'
                    ? 'border-lb-info bg-lb-info-bg'
                    : 'border-lb-warning bg-lb-warning-bg',
            )}
        >
            <ClipboardPen
                class={cn(
                    'mt-0.5 size-5 shrink-0',
                    seance.etat === 'prevue' ? 'text-lb-info' : 'text-lb-warning',
                )}
            />
            <div>
                {#if seance.etat === 'prevue'}
                    <p class="font-semibold">Après la séance</p>
                    <p>
                        Le {new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'long' }).format(date)}, une fois
                        l’heure passée, la séance passera à « À évaluer ». Vous pourrez alors faire le bilan ou indiquer
                        que l’élève était absent.
                    </p>
                {:else}
                    <p class="font-semibold">Bilan à faire</p>
                    <p>
                        {seance.notes_attendues_count - seance.notes_manquantes_count} note{seance.notes_attendues_count -
                            seance.notes_manquantes_count >
                        1
                            ? 's'
                            : ''} saisie(s) sur {seance.notes_attendues_count}, {seance.metriques_count} métrique(s) saisie(s).
                        La séance passera à « Terminée » quand toutes les notions seront notées et au moins une métrique
                        saisie.
                    </p>
                {/if}
            </div>
        </aside>
    {/if}
</PageSeances>
