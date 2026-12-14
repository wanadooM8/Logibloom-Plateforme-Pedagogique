<script lang="ts">
    import { inertia, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import FormErrorSummary from '@/components/FormErrorSummary.svelte';
    import PasswordField from '@/components/PasswordField.svelte';
    import TextField from '@/components/TextField.svelte';
    import { httpErrorMessage, networkErrorMessage } from '@/lib/form-errors';
    import { parsePasswordRules } from '@/lib/password-rules';
    import { login } from '@/routes';
    import { store } from '@/routes/register';

    let { passwordRules = '' }: { passwordRules?: string } = $props();

    let form = $state({
        prenom: '',
        nom: '',
        email: '',
        password: '',
        password_confirmation: '',
    });
    let errors = $state<Record<string, string>>({});
    let generalError = $state('');
    let processing = $state(false);
    let confirmationTouched = $state(false);

    const rules = $derived(parsePasswordRules(passwordRules));
    const hasConfirmation = $derived(form.password_confirmation !== '');
    const passwordsMatch = $derived(hasConfirmation && form.password === form.password_confirmation);
    const confirmationError = $derived(
        errors.password_confirmation ??
            (confirmationTouched && hasConfirmation && !passwordsMatch
                ? 'Les deux mots de passe ne correspondent pas.'
                : undefined),
    );

    function submit(event: SubmitEvent) {
        event.preventDefault();

        router.post(store(), form, {
            preserveScroll: true,
            onStart: () => {
                processing = true;
                errors = {};
                generalError = '';
            },
            onError: (serverErrors) => {
                errors = serverErrors as Record<string, string>;
                form.password = '';
                form.password_confirmation = '';
                confirmationTouched = false;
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
        });
    }
</script>

<AppHead title="Créer mon compte" />

<h1 class="auth-title">Créer mon compte</h1>
<p class="auth-lead">
    Renseignez vos informations. Un e-mail vous sera ensuite envoyé pour
    confirmer votre adresse.
</p>

<FormErrorSummary
    title="Le compte n’a pas pu être créé"
    {errors}
    message={generalError}
/>

<p class="auth-note">Tous les champs sont obligatoires.</p>

<form class="auth-form" onsubmit={submit} novalidate>
    <fieldset>
        <legend>Vos informations</legend>

        <TextField
            id="prenom"
            name="prenom"
            label="Prénom"
            autocomplete="given-name"
            maxlength={50}
            required
            bind:value={form.prenom}
            error={errors.prenom}
        />

        <TextField
            id="nom"
            name="nom"
            label="Nom"
            autocomplete="family-name"
            maxlength={50}
            required
            bind:value={form.nom}
            error={errors.nom}
        />

        <TextField
            id="email"
            name="email"
            label="Adresse e-mail"
            hint="Le lien de confirmation sera envoyé à cette adresse. Exemple : prenom.nom@exemple.fr"
            type="email"
            autocomplete="email"
            inputmode="email"
            maxlength={50}
            required
            bind:value={form.email}
            error={errors.email}
        />
    </fieldset>

    <fieldset>
        <legend>Votre mot de passe</legend>

        <PasswordField
            id="password"
            name="password"
            label="Mot de passe"
            hint={rules.length > 0 ? 'Il doit contenir :' : undefined}
            describedby={rules.length > 0 ? 'password-rules' : undefined}
            autocomplete="new-password"
            passwordrules={passwordRules || undefined}
            required
            bind:value={form.password}
            error={errors.password}
        >
            {#snippet after()}
                {#if rules.length > 0}
                    <ul class="rules" id="password-rules">
                        {#each rules as rule (rule.label)}
                            {@const isMet = rule.isMet(form.password)}
                            <li class:met={isMet}>
                                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    {#if isMet}
                                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                                    {:else}
                                        <circle cx="12" cy="12" r="3" />
                                    {/if}
                                </svg>
                                {rule.label}
                                <span class="sr-only">{isMet ? '(respecté)' : '(à respecter)'}</span>
                            </li>
                        {/each}
                    </ul>
                {/if}
            {/snippet}
        </PasswordField>

        <PasswordField
            id="password_confirmation"
            name="password_confirmation"
            label="Confirmer le mot de passe"
            hint="Saisissez à nouveau le même mot de passe."
            autocomplete="new-password"
            required
            bind:value={form.password_confirmation}
            error={confirmationError}
            onblur={() => (confirmationTouched = true)}
        >
            {#snippet after()}
                {#if passwordsMatch}
                    <p class="match">Les deux mots de passe correspondent.</p>
                {/if}
            {/snippet}
        </PasswordField>
    </fieldset>

    <button class="auth-button" type="submit" disabled={processing}>
        {processing ? 'Création en cours…' : 'Créer mon compte'}
    </button>
</form>

<hr class="auth-separator" />

<p class="auth-alt">Vous avez déjà un compte ?</p>
<a class="auth-button secondary" href={login().url} use:inertia>Se connecter</a>

<style>
    fieldset {
        display: grid;
        gap: 1rem;
        min-width: 0;
        margin: 0;
        padding: 0;
        border: 0;
    }
    legend {
        margin-bottom: 1rem;
        padding: 0;
        color: var(--lb-text);
        font-size: 1rem;
        font-weight: 700;
    }
    .rules {
        display: grid;
        gap: 0.2rem;
        margin: 0;
        padding: 0;
        list-style: none;
        color: var(--lb-muted);
        font-size: 0.75rem;
    }
    .rules li {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .rules li.met {
        color: var(--lb-success);
        font-weight: 600;
    }
    .rules svg {
        flex: 0 0 auto;
        width: 0.9rem;
        height: 0.9rem;
    }
    .match {
        margin: 0;
        color: var(--lb-success);
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
