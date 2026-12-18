<script lang="ts">
    import { inertia, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import FormErrorSummary from '@/components/FormErrorSummary.svelte';
    import PasswordField from '@/components/PasswordField.svelte';
    import TextField from '@/components/TextField.svelte';
    import { httpErrorMessage, networkErrorMessage } from '@/lib/form-errors';
    import { register } from '@/routes';
    import { store } from '@/routes/login';

    let {
        status = '',
        canResetPassword = false,
        passwordRequestUrl = '',
    }: {
        status?: string;
        canResetPassword?: boolean;
        passwordRequestUrl?: string;
    } = $props();

    let email = $state('');
    let password = $state('');
    let processing = $state(false);
    let errors = $state<Record<string, string>>({});
    let generalError = $state('');

    function submit(event: SubmitEvent) {
        event.preventDefault();

        router.post(
            store(),
            { email, password },
            {
                preserveScroll: true,
                onStart: () => {
                    processing = true;
                    errors = {};
                    generalError = '';
                },
                onError: (serverErrors) => {
                    errors = serverErrors as Record<string, string>;
                    password = '';
                },
                onHttpException: (response) => {
                    generalError = httpErrorMessage(response.status);

                    return false;
                },
                onNetworkError: () => {
                    generalError = networkErrorMessage;

                    return false;
                },
                onFinish: () => (processing = false),
            },
        );
    }
</script>

<AppHead title="Connexion" />

{#if status}
    <div class="login-status" role="status">{status}</div>
{/if}

<h1 class="auth-title">Connexion</h1>
<p class="auth-lead">Connectez-vous pour accéder à votre espace professeur.</p>

<FormErrorSummary title="Connexion impossible" {errors} message={generalError} />

<p class="auth-note">Tous les champs sont obligatoires.</p>

<form class="auth-form" onsubmit={submit} novalidate>
    <TextField
        id="email"
        name="email"
        label="Adresse e-mail"
        hint="Celle utilisée à la création du compte. Exemple : prenom.nom@exemple.fr"
        type="email"
        autocomplete="username"
        inputmode="email"
        maxlength={50}
        required
        bind:value={email}
        error={errors.email}
    />

    <PasswordField
        id="password"
        name="password"
        label="Mot de passe"
        autocomplete="current-password"
        required
        bind:value={password}
        error={errors.password}
    />

    {#if canResetPassword && passwordRequestUrl}
        <a class="forgot-link" href={passwordRequestUrl} use:inertia>Mot de passe oublié ?</a>
    {/if}

    <button class="auth-button" type="submit" disabled={processing}>
        {processing ? 'Connexion en cours…' : 'Se connecter'}
    </button>
</form>

<hr class="auth-separator" />

<p class="auth-alt">Vous n’avez pas encore de compte ?</p>
<a class="auth-button secondary" href={register().url} use:inertia>Créer un compte</a>

<style>
    .login-status {
        margin-bottom: 1rem;
        border: 1px solid #86efac;
        border-radius: 0.5rem;
        background: #f0fdf4;
        padding: 0.75rem 1rem;
        color: #166534;
        font-size: 0.875rem;
    }
    .forgot-link {
        justify-self: start;
        display: inline-flex;
        align-items: center;
        min-height: 2.75rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
</style>
