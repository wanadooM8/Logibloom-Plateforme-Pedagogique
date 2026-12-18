/** Classes partagées par les pages de contenu, pour qu'elles restent homogènes en clair comme en sombre. */
export const styles = {
    /** Lien qui a l'apparence d'un bouton (à combiner avec une variante ci-dessous). */
    lien: 'inline-flex h-10 items-center justify-center gap-2 rounded-lg px-4 text-sm font-semibold whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lb-focus',
    carte: 'rounded-xl border border-lb-divider bg-lb-surface shadow-sm',
    boutonPrincipal:
        'bg-lb-primary text-lb-on-primary shadow-sm hover:bg-lb-primary-hover hover:text-lb-on-primary',
    boutonSecondaire:
        'border-2 border-lb-primary bg-lb-surface text-lb-primary hover:bg-lb-primary-soft hover:text-lb-primary',
    boutonTexte:
        'text-lb-primary hover:bg-lb-primary-soft hover:text-lb-primary',
    boutonDanger: 'text-lb-error hover:bg-lb-error-bg hover:text-lb-error',
    boutonIcone:
        'inline-flex size-9 items-center justify-center rounded-md text-lb-muted transition-colors hover:bg-lb-primary-soft hover:text-lb-primary focus-visible:outline-2 focus-visible:outline-lb-primary',
    champ: 'h-11 w-full rounded-lg border border-lb-border bg-lb-surface px-3 text-sm text-lb-text placeholder:text-lb-muted focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-lb-primary',
    pastille:
        'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors',
    pastilleActive: 'border-lb-primary bg-lb-primary-soft text-lb-primary',
    pastilleInactive:
        'border-lb-border bg-lb-surface text-lb-text hover:bg-lb-primary-soft/60',
} as const;
