<script lang="ts">
    import { tick } from 'svelte';

    type Props = {
        /** Titre du récapitulatif (ex. « Connexion impossible »). */
        title: string;
        /** Erreurs par nom de champ, telles que renvoyées par le serveur. */
        errors: Record<string, string>;
        /** Id du champ de saisie associé à chaque clé d'erreur. */
        fieldIds?: Record<string, string>;
        /** Erreur générale, sans champ associé (serveur indisponible…). */
        message?: string;
    };

    let { title, errors, fieldIds = {}, message = '' }: Props = $props();
    let summary = $state<HTMLDivElement>();

    const entries = $derived(Object.entries(errors));
    const isVisible = $derived(entries.length > 0 || message !== '');

    /** Place le focus sur le récapitulatif pour qu'il soit lu en premier. */
    $effect(() => {
        if (isVisible) {
            void tick().then(() => summary?.focus());
        }
    });

    function focusField(event: MouseEvent, field: string) {
        const input = document.getElementById(fieldIds[field] ?? field);

        if (input) {
            event.preventDefault();
            input.focus();
        }
    }
</script>

{#if isVisible}
    <div bind:this={summary} class="summary" role="alert" tabindex="-1">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.1A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0z" />
        </svg>
        <div>
            <strong>{title}</strong>
            {#if message}<p>{message}</p>{/if}
            {#if entries.length > 0}
                <ul>
                    {#each entries as [field, error] (field)}
                        <li>
                            <a href="#{fieldIds[field] ?? field}" onclick={(event) => focusField(event, field)}>{error}</a>
                        </li>
                    {/each}
                </ul>
            {/if}
        </div>
    </div>
{/if}

<style>
    .summary {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        margin: 0 0 1rem;
        padding: 0.85rem 1rem;
        border: 1.5px solid var(--lb-error);
        border-radius: var(--lb-radius);
        background: var(--lb-error-bg);
        color: var(--lb-text);
        font-size: 0.875rem;
    }
    .summary:focus {
        outline: 3px solid var(--lb-focus);
        outline-offset: 2px;
    }
    svg {
        flex: 0 0 1.25rem;
        width: 1.25rem;
        color: var(--lb-error);
    }
    strong {
        display: block;
        margin-bottom: 0.2rem;
    }
    p,
    ul {
        margin: 0;
        line-height: 1.4;
    }
    ul {
        padding-left: 1.1rem;
    }
    li + li {
        margin-top: 0.2rem;
    }
    a {
        color: var(--lb-error);
        font-weight: 600;
        text-decoration: underline;
    }
</style>
