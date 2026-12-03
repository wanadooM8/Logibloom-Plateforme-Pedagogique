<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import AuthHomeLink from '@/components/AuthHomeLink.svelte';
    import Logo from '@/components/Logo.svelte';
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
        <Link href={home()} class="auth-logo" aria-label="LogiBloom, accueil">
            <Logo />
        </Link>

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
    <AuthHomeLink />
</main>

<style>
    .auth-shell {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100svh;
        padding: 3rem 1rem;
        background: #063b29;
        color: #0f172a;
        font-family: var(--lb-font);
    }

    .auth-panel {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        width: min(100%, 30rem);
        padding: 1.5rem;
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
        align-self: flex-start;
        color: inherit;
        text-decoration: none;
    }

    .auth-logo :global(.logo) {
        gap: 0.75rem;
        color: #222956;
        --lb-brand: #222956;
    }

    .auth-logo :global(.logo svg) {
        width: 2.75rem;
    }

    .auth-logo :global(.logo span) {
        font-size: 1.5rem;
    }

    .auth-content {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    .auth-content :global(a) { color: #5b21b6; }
    .auth-content :global(a:hover) { color: #4c1d95; }

    .auth-heading { margin-bottom: 1.5rem; }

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
    }

    @media (min-width: 640px) {
        .auth-panel { padding: 2rem; }
    }
</style>
