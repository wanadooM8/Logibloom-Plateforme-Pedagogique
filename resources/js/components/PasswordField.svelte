<script lang="ts">
    import type { ComponentProps } from 'svelte';
    import TextField from './TextField.svelte';

    type Props = Omit<ComponentProps<typeof TextField>, 'value' | 'type' | 'end'> & { value?: string };

    let { value = $bindable(''), describedby, after: extraAfter, onblur, ...rest }: Props = $props();
    let visible = $state(false);
    let capsLockOn = $state(false);

    const capsLockId = $derived(`${rest.id}-capslock`);

    /** Prévient l'erreur de saisie la plus fréquente sur un mot de passe. */
    function detectCapsLock(event: KeyboardEvent) {
        capsLockOn = event.getModifierState?.('CapsLock') ?? false;
    }
</script>

<TextField
    {...rest}
    bind:value
    type={visible ? 'text' : 'password'}
    describedby={[describedby, capsLockOn ? capsLockId : ''].filter(Boolean).join(' ') || undefined}
    onkeydown={detectCapsLock}
    onkeyup={detectCapsLock}
    onblur={(event) => {
        capsLockOn = false;
        onblur?.(event);
    }}
>
    {#snippet end()}
        <button type="button" class="toggle" aria-controls={rest.id} aria-pressed={visible} onclick={() => (visible = !visible)}>
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                {#if visible}
                    <path d="M3 3l18 18M10.6 6.2A10 10 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-3 3.6M6.5 7.6A16 16 0 0 0 2.5 12S6 18 12 18a9.7 9.7 0 0 0 4-.9" />
                {:else}
                    <path d="M2.5 12S6 6 12 6s9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                    <circle cx="12" cy="12" r="2.5" />
                {/if}
            </svg>
            {visible ? 'Masquer' : 'Afficher'}<span class="sr-only"> {rest.label.toLowerCase()}</span>
        </button>
    {/snippet}

    {#snippet after()}
        {#if capsLockOn}
            <p class="caps" id={capsLockId} role="status">Attention : la touche Verr. Maj. est activée.</p>
        {/if}
        {#if extraAfter}{@render extraAfter()}{/if}
    {/snippet}
</TextField>

<style>
    .toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        flex: 0 0 auto;
        min-height: 2.75rem;
        padding: 0 0.6rem;
        border: 0;
        border-radius: 0.4rem;
        background: transparent;
        color: var(--lb-primary);
        font: inherit;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }
    .toggle:focus-visible { outline: 3px solid var(--lb-focus); }
    svg { width: 1.25rem; height: 1.25rem; }
    .caps {
        margin: 0;
        color: var(--lb-warning, #92400e);
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
