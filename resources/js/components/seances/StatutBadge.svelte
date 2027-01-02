<script lang="ts">
    import Calendar from '@lucide/svelte/icons/calendar';
    import CircleCheck from '@lucide/svelte/icons/circle-check';
    import ClipboardPen from '@lucide/svelte/icons/clipboard-pen';
    import { libellesEtat, type EtatSeance } from '@/lib/seances';
    import { cn } from '@/lib/utils';

    let {
        etat,
        neutre = false,
        class: className = '',
    }: {
        etat: EtatSeance;
        /** Étape du cycle qui n'est pas l'état courant : contour gris. */
        neutre?: boolean;
        class?: string;
    } = $props();

    const couleurs: Record<EtatSeance, string> = {
        prevue: 'border-lb-info bg-lb-info-bg text-lb-info',
        a_evaluer: 'border-lb-warning bg-lb-warning-bg text-lb-warning',
        terminee: 'border-lb-success bg-lb-success-bg text-lb-success',
    };

    const icones = { prevue: Calendar, a_evaluer: ClipboardPen, terminee: CircleCheck };
    const Icone = $derived(icones[etat]);
</script>

<span
    class={cn(
        'inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
        neutre ? 'border-lb-border bg-lb-surface text-lb-text' : couleurs[etat],
        className,
    )}
>
    <Icone class="size-3.5" aria-hidden="true" />
    {libellesEtat[etat]}
</span>
