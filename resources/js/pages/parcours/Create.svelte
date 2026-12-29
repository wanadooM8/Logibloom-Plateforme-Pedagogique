<script module lang="ts">
    import type { MatiereParcours } from '@/lib/parcours';

    export const layout = {
        breadcrumbs: [
            { title: 'Parcours', href: '/parcours' },
            { title: 'Nouveau parcours', href: '/parcours/create' },
        ],
    };
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import Check from '@lucide/svelte/icons/check';
    import AppHead from '@/components/AppHead.svelte';
    import PageParcours from '@/components/parcours/PageParcours.svelte';
    import ParcoursFormulaire from '@/components/parcours/ParcoursFormulaire.svelte';
    import { Button } from '@/components/ui/button';
    import {
        coefficientsParcours,
        selectionnerMatieres,
        type NotionParcours,
    } from '@/lib/parcours';
    import { styles } from '@/lib/styles';

    let {
        matieresDisponibles,
        niveaux,
    }: {
        matieresDisponibles: MatiereParcours[];
        niveaux: string[];
    } = $props();

    let nom = $state('');
    let niveau = $state('');
    let description = $state('');
    let matiereIdsSelectionnees = $state<number[]>([]);
    let enCours = $state(false);
    let erreurs = $state<Record<string, string>>({});

    /* svelte-ignore state_referenced_locally */
    let coefficients = $state(coefficientsParcours(matieresDisponibles));

    const matieresSelectionnees = $derived(
        selectionnerMatieres(matieresDisponibles, matiereIdsSelectionnees),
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

        router.post('/parcours', donnees, {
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
</script>

<AppHead title="Nouveau parcours" />

<form onsubmit={enregistrer} novalidate>
    <PageParcours
        titre="Nouveau parcours"
        description="Donnez-lui un nom, puis ajoutez ses matières et leurs notions."
        retour={{ href: '/parcours', libelle: 'Retour aux parcours' }}
    >
        {#snippet actions()}
            <Link
                href="/parcours"
                class="{styles.lien} h-11 {styles.boutonTexte}"
            >
                Annuler
            </Link>
            <Button
                type="submit"
                class="{styles.boutonPrincipal} h-11 px-5 font-semibold"
                disabled={enCours}
            >
                <Check class="size-4" />
                {enCours ? 'Création…' : 'Créer le parcours'}
            </Button>
        {/snippet}

        <ParcoursFormulaire
            mode="creation"
            {matieresDisponibles}
            {niveaux}
            bind:nom
            bind:niveau
            bind:description
            bind:matiereIdsSelectionnees
            bind:coefficients
            {erreurs}
        />
    </PageParcours>
</form>
