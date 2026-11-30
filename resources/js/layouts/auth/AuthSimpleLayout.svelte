<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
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
            {#if title}
                <h1>{title}</h1>
            {/if}
            {#if description}
                <p class="auth-description">{description}</p>
            {/if}
            {@render children?.()}
        </div>
    </section>

    <aside class="auth-brand" aria-label="LogiBloom">
        <div class="auth-brand-card">
            <Logo size="lg" />
        </div>
    </aside>
</main>

<style>
    .auth-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        min-height: 100svh;
        background: var(--lb-bg);
        color: var(--lb-text);
        font-family: var(--lb-font);
    }

    .auth-panel {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: clamp(1.5rem, 5vh, 3.5rem) clamp(1.5rem, 6vw, 5rem);
    }

    .auth-logo {
        display: inline-flex;
        margin-bottom: clamp(1.5rem, 4vh, 2.5rem);
        color: inherit;
        text-decoration: none;
    }

    .auth-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        justify-content: center;
        width: min(100%, 26rem);
        padding-bottom: 2rem;
    }

    h1 {
        margin: 0;
        color: var(--lb-text);
        font-size: clamp(1.8rem, 4vw, 2.4rem);
        line-height: 1.15;
    }

    .auth-description {
        margin: 0.4rem 0 1.5rem;
        color: var(--lb-muted);
        line-height: 1.5;
    }

    .auth-brand {
        display: grid;
        place-items: center;
        min-height: 100%;
        padding: clamp(2rem, 6vw, 5rem);
        background: var(--lb-panel);
    }

    .auth-brand-card {
        display: grid;
        place-items: center;
        width: min(100%, 31rem);
        min-height: 9rem;
        padding: clamp(1.5rem, 4vw, 3rem);
        border-radius: 1.5rem;
        background: #fff;
        box-shadow: 0 1.5rem 4rem rgb(0 0 0 / 14%);
    }

    @media (max-width: 760px) {
        .auth-shell {
            grid-template-columns: minmax(0, 1fr);
        }

        .auth-panel {
            min-height: 100svh;
            padding: 1.5rem clamp(1.25rem, 6vw, 3rem);
        }

        .auth-content {
            padding-bottom: 1rem;
        }

        .auth-brand {
            display: none;
        }
    }
</style>
