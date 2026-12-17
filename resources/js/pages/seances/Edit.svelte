<script module lang="ts">
    import { index } from '@/routes/seances';

    export const layout = {
        breadcrumbs: [
            { title: 'Séances', href: index() },
            { title: 'Modifier la séance', href: index() },
        ],
    };
</script>

<script lang="ts">
    import type { ComponentProps } from 'svelte';
    import SeanceForm from '@/components/seances/SeanceForm.svelte';

    let { seance, apprenants, matieres, notions, parcours }: ComponentProps<typeof SeanceForm> = $props();
</script>

{#key seance?.id_seance}
    <SeanceForm {seance} {apprenants} {matieres} {notions} {parcours} />
{/key}
