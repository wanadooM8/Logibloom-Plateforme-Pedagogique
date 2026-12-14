<script lang="ts">
    import { Link, router } from "@inertiajs/svelte";
    import { tick } from "svelte";
    import PasswordField from "../../components/PasswordField.svelte";
    import TextField from "../../components/TextField.svelte";

    let {
        status = "",
        canResetPassword = false,
        passwordRequestUrl = "",
    }: {
        status?: string;
        canResetPassword?: boolean;
        passwordRequestUrl?: string;
    } = $props();
    let email = $state("");
    let password = $state("");
    let processing = $state(false);
    let errors = $state<Record<string, string>>({});
    let alertEl = $state<HTMLDivElement>();

    const passwordError = $derived(
        errors.auth
            ? "Erreur : saisissez à nouveau votre mot de passe."
            : errors.password,
    );

    function submit(event: SubmitEvent) {
        event.preventDefault();

        router.post(
            "/connexion",
            { email, password },
            {
                preserveScroll: true,
                onStart: () => {
                    processing = true;
                    errors = {};
                },
                onError: async (serverErrors) => {
                    errors = serverErrors as Record<string, string>;
                    password = "";
                    await tick();
                    alertEl?.focus(); // annonce l'erreur aux lecteurs d'écran
                },
                onFinish: () => (processing = false),
            },
        );
    }
</script>

<svelte:head>
    <title>Connexion</title>
</svelte:head>

{#if status}
    <div class="login-status" role="status">{status}</div>
{/if}

<h1>Connexion</h1>
<p class="lead">Connectez-vous pour accéder à votre espace professeur.</p>

{#if errors.auth}
    <div bind:this={alertEl} class="login-error" role="alert" tabindex="-1">
        <svg
            viewBox="0 0 24 24"
            aria-hidden="true"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
        >
            <path
                d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.1A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0z"
            />
        </svg>
        <div>
            <strong>Connexion impossible</strong>
            <p>{errors.auth}</p>
        </div>
    </div>
{/if}

<p class="note">Tous les champs sont obligatoires.</p>

<form onsubmit={submit} novalidate>
    <TextField
        id="email"
        label="Adresse e-mail"
        hint="Celle utilisée à la création du compte. Exemple : prenom.nom@exemple.fr"
        type="email"
        autocomplete="email"
        inputmode="email"
        required
        bind:value={email}
        error={errors.email}
    />

    <PasswordField
        id="password"
        label="Mot de passe"
        autocomplete="current-password"
        required
        bind:value={password}
        error={passwordError}
    />

    {#if canResetPassword && passwordRequestUrl}
        <Link class="forgot-link" href={passwordRequestUrl}>
            Mot de passe oublié ?
        </Link>
    {/if}

    <button class="submit-button" type="submit" disabled={processing}>
        {processing ? "Connexion en cours…" : "Se connecter"}
    </button>
</form>

<hr />

<p class="alt">Vous n’avez pas encore de compte ?</p>
<a class="register-button" href="/register">Créer un compte</a>

<style>
    h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.025em;
    }
    .lead {
        margin: 0.375rem 0 1.5rem;
        color: var(--lb-muted);
        font-size: 0.875rem;
        line-height: 1.4;
    }
    .note {
        margin: 0 0 1rem;
        color: var(--lb-muted);
        font-size: 0.75rem;
    }
    form {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        width: 100%;
        min-width: 0;
    }

    .login-status {
        margin-bottom: 1rem;
        border: 1px solid #86efac;
        border-radius: 0.5rem;
        background: #f0fdf4;
        padding: 0.75rem 1rem;
        color: #166534;
        font-size: 0.875rem;
    }
    .login-error {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        margin: 0 0 1rem;
        padding: 0.85rem 1rem;
        border: 1.5px solid var(--lb-error);
        border-radius: var(--lb-radius);
        background: var(--lb-error-bg);
        color: var(--lb-text);
    }
    .login-error:focus {
        outline: 3px solid var(--lb-focus);
        outline-offset: 2px;
    }
    .login-error svg {
        flex: 0 0 1.25rem;
        width: 1.25rem;
        color: var(--lb-error);
    }
    .login-error strong {
        display: block;
        margin-bottom: 0.2rem;
    }
    .login-error p {
        margin: 0;
        line-height: 1.4;
    }
    .submit-button,
    .register-button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-width: 0;
        min-height: 2.9rem;
        border: 2px solid var(--lb-primary);
        border-radius: var(--lb-radius);
        font: inherit;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }
    .submit-button {
        background: var(--lb-primary);
        color: var(--lb-on-primary);
    }
    .submit-button:hover:not(:disabled) {
        background: var(--lb-primary-hover);
    }
    .submit-button:disabled {
        cursor: wait;
        opacity: 0.7;
    }
    .register-button {
        background: transparent;
        color: var(--lb-primary);
    }
    .submit-button:focus-visible,
    .register-button:focus-visible {
        outline: 3px solid var(--lb-focus);
        outline-offset: 2px;
    }
    hr {
        width: 100%;
        margin: 1rem 0 0.2rem;
        border: 0;
        border-top: 1px solid var(--lb-divider);
    }
    .alt {
        margin: 0.5rem 0 0;
        text-align: center;
        color: var(--lb-muted);
        font-size: 1rem;
    }
    .register-button {
        margin-top: 0.8rem;
    }
</style>
