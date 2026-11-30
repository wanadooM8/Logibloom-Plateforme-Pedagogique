<script lang="ts">
    import type { Snippet } from 'svelte';
    import type { HTMLInputAttributes } from 'svelte/elements';

    interface Props extends Omit<HTMLInputAttributes, 'value' | 'id' | 'type'> {
        id: string;
        label: string;
        hint?: string;
        error?: string;
        type?: string;
        value?: string;
        /** Contenu placé à droite dans le champ (ex. bouton « Afficher »). */
        end?: Snippet;
    }

    let { id, label, hint, error, type = 'text', value = $bindable(''), end, ...rest }: Props = $props();

    const hintId = $derived(`${id}-hint`);
    const errorId = $derived(`${id}-error`);
    const describedBy = $derived([hint ? hintId : '', error ? errorId : ''].filter(Boolean).join(' ') || undefined);
</script>

<div class="field">
    <label for={id}>{label}</label>
    {#if hint}<p class="hint" id={hintId}>{hint}</p>{/if}

    <div class="control" class:invalid={!!error}>
        <input {id} {type} bind:value aria-invalid={error ? 'true' : undefined} aria-describedby={describedBy} {...rest} />
        {#if end}{@render end()}{/if}
    </div>

    {#if error}<p class="error" id={errorId}>{error}</p>{/if}
</div>

<style>
    .field { display: grid; gap: 0.35rem; }
    label { font-weight: 700; font-size: 1.05rem; }
    .hint, .error { margin: 0; font-size: 0.95rem; line-height: 1.4; }
    .hint { color: var(--lb-muted); }
    .error { color: var(--lb-error); font-weight: 600; }

    .control {
        display: flex;
        align-items: center;
        min-height: 3rem;
        padding-inline: 0.9rem 0.5rem;
        border: 1.5px solid var(--lb-border);
        border-radius: var(--lb-radius);
        background: var(--lb-surface);
    }
    .control:focus-within { outline: 3px solid var(--lb-focus); outline-offset: 2px; }
    .control.invalid { border: 2px solid var(--lb-error); }

    input {
        flex: 1;
        min-width: 0;
        min-height: 2.75rem;
        padding: 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--lb-text);
        font: inherit;
    }
</style>
