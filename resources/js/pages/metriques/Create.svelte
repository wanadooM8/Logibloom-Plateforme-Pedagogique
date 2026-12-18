<script module lang="ts">
    import { create, index } from '@/routes/metriques';

    export const layout = {
        breadcrumbs: [
            { title: 'Métriques', href: index() },
            { title: 'Ajouter une métrique', href: create() },
        ],
    };
</script>

<script lang="ts">
    import MetriqueForm from '@/components/metriques/MetriqueForm.svelte';
    import type { OptionsFormulaireMetrique } from '@/lib/metriques';

    let { piliers, indicateurs, indicateursUtilises }: OptionsFormulaireMetrique =
        $props();
</script>

<MetriqueForm {piliers} {indicateurs} {indicateursUtilises} />
