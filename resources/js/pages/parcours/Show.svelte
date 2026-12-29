<script module lang="ts">
    import type { ParcoursDetail as ParcoursDetailProps } from '@/lib/parcours';

    export const layout = (props: { parcours: ParcoursDetailProps }) => ({
        breadcrumbs: [
            { title: 'Parcours', href: '/parcours' },
            { title: props.parcours.nom, href: `/parcours/${props.parcours.id_parcours}` },
        ],
    });
</script>

<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import Save from '@lucide/svelte/icons/save';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import PageParcours from '@/components/parcours/PageParcours.svelte';
    import ParcoursFormulaire from '@/components/parcours/ParcoursFormulaire.svelte';
    import { Button } from '@/components/ui/button';
    import {
        coefficientsParcours,
        selectionnerMatieres,
        type EffectifsParcours,
        type MatiereParcours,
        type NotionParcours,
        type ParcoursDetail,
    } from '@/lib/parcours';
    import { styles } from '@/lib/styles';
    import { cn } from '@/lib/utils';

    let {
        parcours,
        matiereIds,
        matieresDisponibles,
        effectifs,
    }: {
        parcours: ParcoursDetail;
        matiereIds: number[];
        matieresDisponibles: MatiereParcours[];
        effectifs: EffectifsParcours;
    } = $props();

    /* svelte-ignore state_referenced_locally */
    let nom = $state(parcours.nom);
    /* svelte-ignore state_referenced_locally */
    let niveau = $state(parcours.niveau);
    /* svelte-ignore state_referenced_locally */
    let description = $state(parcours.description ?? '');
    /* svelte-ignore state_referenced_locally */
    let matiereIdsSelectionnees = $state([...matiereIds]);
    let enCours = $state(false);
    let erreurs = $state<Record<string, string>>({});

    /* svelte-ignore state_referenced_locally */
    let coefficients = $state(coefficientsParcours(matieresDisponibles));

    const matieresSelectionnees = $derived(
        selectionnerMatieres(matieresDisponibles, matiereIdsSelectionnees),
    );
    const nombreNotions = $derived(
        matieresSelectionnees.reduce(
            (total, matiere) => total + (matiere.notions?.length ?? 0),
            0,
        ),
    );
    const descriptionResume = $derived(
        `${matieresSelectionnees.length} matière${matieresSelectionnees.length > 1 ? 's' : ''} · ${nombreNotions} notion${nombreNotions > 1 ? 's' : ''} · ${effectifs.total} apprenant${effectifs.total > 1 ? 's' : ''}`,
    );

    function enregistrer(event: SubmitEvent) {
        event.preventDefault();

        const donnees = {
            nom: nom.trim(),
            niveau: niveau.trim(),
            description: description.trim() || null,
            matiere_ids: matiereIdsSelectionnees,
            notions: matieresSelectionnees.flatMap((matiere) =>
                (matiere.notions ?? []).map((notion: NotionParcours) => ({
                    id_notion: notion.id_notion,
                    coef_progression:
                        coefficients[notion.id_notion] ?? notion.coef_progression,
                })),
            ),
        };

        router.put(`/parcours/${parcours.id_parcours}`, donnees, {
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
        });
    }

    function supprimer() {
        if (window.confirm(`Supprimer le parcours « ${parcours.nom} » ?`)) {
            router.delete(`/parcours/${parcours.id_parcours}`);
        }
    }
</script>

<AppHead title={`Parcours ${parcours.nom}`} />

<form onsubmit={enregistrer}>
    <PageParcours
        titre={`Parcours ${parcours.nom}`}
        description={descriptionResume}
        retour={{ href: '/parcours', libelle: 'Retour aux parcours' }}
    >
        {#snippet actions()}
            <Button
                type="button"
                variant="ghost"
                class={cn(styles.boutonDanger, 'h-11 px-4 font-semibold')}
                disabled={enCours}
                onclick={supprimer}
            >
                <Trash2 class="size-4" />
                Supprimer
            </Button>
            <Button
                type="submit"
                class="{styles.boutonPrincipal} h-11 px-5 font-semibold"
                disabled={enCours}
            >
                <Save class="size-4" />
                {enCours ? 'Enregistrement…' : 'Enregistrer'}
            </Button>
        {/snippet}

        <ParcoursFormulaire
            mode="edition"
            {matieresDisponibles}
            bind:nom
            bind:niveau
            bind:description
            bind:matiereIdsSelectionnees
            bind:coefficients
            {erreurs}
            {effectifs}
        />
    </PageParcours>
</form>
