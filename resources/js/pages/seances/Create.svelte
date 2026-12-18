<script module lang="ts">
    import { create, index } from '@/routes/seances';

    export const layout = {
        breadcrumbs: [
            { title: 'Séances', href: index() },
            { title: 'Planifier une séance', href: create() },
        ],
    };
</script>

<script lang="ts">
    import SeanceForm from '@/components/seances/SeanceForm.svelte';
    import type { ApprenantResume, MatiereResume, ParcoursResume } from '@/lib/seances';

    let {
        apprenants,
        matieres,
        notions,
        parcours,
    }: {
        apprenants: ApprenantResume[];
        matieres: MatiereResume[];
        notions: Array<{ id_notion: number; nom: string; id_matiere: number }>;
        parcours: ParcoursResume[];
    } = $props();
</script>

<SeanceForm {apprenants} {matieres} {notions} {parcours} />
