<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import Logo from '@/components/AppLogo.svelte';
    import { home } from '@/routes';

    let {
        title = '',
        description = '',
        children,
    }: {
        title?: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<main class="auth-shell">
    <section class="auth-panel">
        <div class="auth-logo-container">
            <Link href={home()} class="auth-logo" aria-label="LogiBloom, accueil">
                <Logo />
            </Link>
        </div>

        <div class="auth-content">
            {#if title || description}
                <header class="auth-heading">
                    {#if title}
                        <h1>{title}</h1>
                    {/if}
                    {#if description}
                        <p class="auth-description">{description}</p>
                    {/if}
                </header>
            {/if}
            {@render children?.()}
        </div>

    </section>
</main>

<style>
    .auth-shell {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100svh;
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        padding: clamp(1rem, 6vh, 3rem) clamp(0.75rem, 4vw, 1.5rem);
        background: #063b29;
        color: #0f172a;
        font-family: var(--lb-font);
    }

    .auth-panel {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        box-sizing: border-box;
        width: 100%;
        max-width: 30rem;
        min-width: 0;
        padding: 1rem;
        border-radius: 1rem;
        background: #f4f6fb;
        box-shadow: 0 1.5rem 4rem rgb(0 0 0 / 18%);
        --background: #fff;
        --foreground: #0f172a;
        --muted: #f1f5f9;
        --muted-foreground: #64748b;
        --border: #cbd5e1;
        --input: #cbd5e1;
        --primary: #353299;
        --primary-foreground: #fff;
        --secondary: #e2e8f0;
        --secondary-foreground: #0f172a;
        --ring: #353299;
        --lb-muted: #64748b;
        --lb-primary: #353299;
        --lb-primary-hover: #2c2980;
        --lb-on-primary: #fff;
    }

    .auth-logo {
        display: inline-flex;
        align-self: center;
        color: inherit;
        text-decoration: none;
    }

    .auth-logo-container {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .auth-logo :global(.logo) {
        gap: 0.75rem;
        color: #222956;
        --lb-brand: #222956;
    }

    .auth-logo :global(.logo-emblem) {
        width: 4rem;
        height: auto;
    }

    .auth-logo :global(.logo-gears) {
        width: 2.875rem;
        height: auto;
    }

    .auth-logo :global(.logo-wordmark) {
        font-size: 2.1rem;
    }

    .auth-content {
        display: flex;
        flex-direction: column;
        width: 100%;
        min-width: 0;
    }

    .auth-content :global(form) {
        width: 100%;
        min-width: 0;
    }

    .auth-content :global(form > *) {
        min-width: 0;
        max-width: 100%;
    }

    .auth-content :global(a) { color: #5b21b6; }
    .auth-content :global(a:hover) { color: #4c1d95; }

    .auth-heading {
        min-width: 0;
        margin-bottom: 1.5rem;
        overflow-wrap: anywhere;
    }

    h1 {
        margin: 0;
        color: #0f172a;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: -0.025em;
        line-height: 1.25;
    }

    .auth-description {
        margin: 0.375rem 0 0;
        color: #64748b;
        font-size: 0.875rem;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    @media (min-width: 640px) {
        .auth-panel { padding: 2rem; }
    }
</style>
