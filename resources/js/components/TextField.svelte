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
        /** Contenu placé sous le champ (ex. règles du mot de passe). */
        after?: Snippet;
        /** Ids d'autres éléments qui décrivent le champ. */
        describedby?: string;
        /** Règles lues par les gestionnaires de mots de passe (Safari, 1Password…). */
        passwordrules?: string;
    }

    let { id, label, hint, error, type = 'text', value = $bindable(''), end, after, describedby, ...rest }: Props = $props();

    const hintId = $derived(`${id}-hint`);
    const errorId = $derived(`${id}-error`);
    const describedBy = $derived([hint ? hintId : '', describedby ?? '', error ? errorId : ''].filter(Boolean).join(' ') || undefined);
</script>

<div class="field">
    <label for={id}>{label}</label>
    {#if hint}<p class="hint" id={hintId}>{hint}</p>{/if}

    <div class="control" class:invalid={!!error}>
        <input {id} {type} bind:value aria-invalid={error ? 'true' : undefined} aria-describedby={describedBy} {...rest} />
        {#if end}{@render end()}{/if}
    </div>

    {#if error}<p class="error" id={errorId}>{error}</p>{/if}
    {#if after}{@render after()}{/if}
</div>

<style>
    .field {
        display: grid;
        gap: 0.375rem;
        width: 100%;
        min-width: 0;
    }
    label { color: #0f172a; font-weight: 700; font-size: 0.875rem; }
    .hint, .error { margin: 0; font-size: 0.75rem; line-height: 1.4; }
    .hint { color: var(--lb-muted); }
    .error { color: var(--lb-error); font-weight: 600; }

    .control {
        display: flex;
        align-items: center;
        width: 100%;
        min-width: 0;
        min-height: 2.75rem;
        padding-inline: 0.875rem 0.5rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        background: #fff;
    }
    .control:focus-within { border-color: #353299; outline: 1px solid #353299; outline-offset: 0; }
    .control.invalid { border: 2px solid var(--lb-error); }

    input {
        flex: 1;
        min-width: 0;
        width: 100%;
        min-height: 2.625rem;
        padding: 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: #0f172a;
        font-size: 0.875rem;
    }
</style>
