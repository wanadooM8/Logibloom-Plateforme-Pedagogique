<script module lang="ts">
    import type { Metrique } from '@/lib/metriques';
    import { edit, index } from '@/routes/metriques';

    export const layout = (props: { metrique: Metrique }) => ({
        breadcrumbs: [
            { title: 'Métriques', href: index() },
            { title: props.metrique.nom, href: edit(props.metrique.id_metrique) },
        ],
    });
</script>

<script lang="ts">
    import MetriqueForm from '@/components/metriques/MetriqueForm.svelte';
    import type { OptionsFormulaireMetrique } from '@/lib/metriques';

    let {
        metrique,
        piliers,
        indicateurs,
        indicateursUtilises,
    }: OptionsFormulaireMetrique & { metrique: Metrique } = $props();
</script>

{#key metrique.id_metrique}
    <MetriqueForm {metrique} {piliers} {indicateurs} {indicateursUtilises} />
{/key}
