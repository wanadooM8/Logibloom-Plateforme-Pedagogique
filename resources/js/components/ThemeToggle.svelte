<script lang="ts">
    import { themeState } from '@/lib/theme.svelte';

    const { resolvedAppearance, updateAppearance } = themeState();

    const isDark = $derived(resolvedAppearance() === 'dark');
    const label = $derived(isDark ? 'Activer le thème clair' : 'Activer le thème sombre');
</script>

<button
    type="button"
    class="toggle"
    onclick={() => updateAppearance(isDark ? 'light' : 'dark')}
    aria-label={label}
    title={label}
>
    {#if isDark}
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
        </svg>
    {:else}
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
        </svg>
    {/if}
</button>

<style>
    .toggle {
        display: grid;
        place-items: center;
        width: 2.75rem;
        height: 2.75rem;
        border: 1px solid var(--lb-divider);
        border-radius: 999px;
        background: var(--lb-surface);
        color: var(--lb-text);
        cursor: pointer;
    }
    .toggle:hover { border-color: var(--lb-border); }
    .toggle:focus-visible { outline: 3px solid var(--lb-focus); outline-offset: 2px; }
    svg { width: 1.3rem; height: 1.3rem; }
</style>
