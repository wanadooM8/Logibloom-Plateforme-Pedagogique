<script lang="ts">
    import { Link } from "@inertiajs/svelte";
    import type { Snippet } from "svelte";
    import Logo from "@/components/AppLogo.svelte";
    import { home } from "@/routes";

    let {
        title = "",
        description = "",
        children,
    }: {
        title?: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<main class="auth-shell">
    <section class="auth-panel">
        <div class="flex justify-center">
            <Link
                href={home()}
                class="inline-flex"
                aria-label="LogiBloom, accueil"
            >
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
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        min-height: 100svh;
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
        /* Le panneau reste clair quel que soit le thème : on fixe ses jetons
           pour garder un contraste AA (texte secondaire ≥ 4,5:1 sur #f4f6fb). */
        --lb-text: #0f172a;
        --lb-muted: #475569;
        --lb-divider: #dfe2ee;
        --lb-primary: #353299;
        --lb-primary-hover: #2c2980;
        --lb-on-primary: #fff;
        --lb-error: #b91c1c;
        --lb-error-bg: #fde2e2;
        --lb-focus: #6d63f5;
        --lb-success: #047857;
        --lb-warning: #92400e;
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

    .auth-content :global(a) {
        color: #5b21b6;
    }
    .auth-content :global(a:hover) {
        color: #4c1d95;
    }

    /* Éléments communs aux pages d'authentification (critère d'homogénéité). */
    .auth-content :global(.auth-title) {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.025em;
    }
    .auth-content :global(.auth-lead) {
        margin: 0.375rem 0 1.5rem;
        color: var(--lb-muted);
        font-size: 0.875rem;
        line-height: 1.4;
    }
    .auth-content :global(.auth-note) {
        margin: 0 0 1rem;
        color: var(--lb-muted);
        font-size: 0.75rem;
    }
    .auth-content :global(.auth-form) {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
    }
    .auth-content :global(.auth-button) {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-width: 0;
        min-height: 2.75rem;
        border: 2px solid var(--lb-primary);
        border-radius: var(--lb-radius);
        background: var(--lb-primary);
        color: var(--lb-on-primary);
        font: inherit;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }
    .auth-content :global(.auth-button:hover:not(:disabled)) {
        background: var(--lb-primary-hover);
        color: var(--lb-on-primary);
    }
    .auth-content :global(.auth-button:disabled) {
        cursor: wait;
        opacity: 0.7;
    }
    .auth-content :global(.auth-button.secondary) {
        margin-top: 0.8rem;
        background: transparent;
        color: var(--lb-primary);
    }
    .auth-content :global(.auth-button.secondary:hover) {
        background: #ebeafb;
        color: var(--lb-primary-hover);
    }
    .auth-content :global(.auth-button:focus-visible) {
        outline: 3px solid var(--lb-focus);
        outline-offset: 2px;
    }
    .auth-content :global(.auth-separator) {
        width: 100%;
        margin: 1.5rem 0 0.2rem;
        border: 0;
        border-top: 1px solid var(--lb-divider);
    }
    .auth-content :global(.auth-alt) {
        margin: 0.5rem 0 0;
        color: var(--lb-muted);
        font-size: 1rem;
        text-align: center;
    }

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
        color: var(--lb-muted);
        font-size: 0.875rem;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    @media (min-width: 640px) {
        .auth-panel {
            padding: 2rem;
        }
    }
</style>
