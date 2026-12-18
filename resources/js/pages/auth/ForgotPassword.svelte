<script module lang="ts">
    export const layout = {
        title: 'Mot de passe oublié',
        description: 'Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';

    let {
        status = '',
        requestUrl = '/professor/forgot-password',
    }: {
        status?: string;
        requestUrl?: string;
    } = $props();
</script>

<AppHead title="Mot de passe oublié" />

{#if status}
    <div class="mb-4 text-center text-sm font-medium text-green-600">
        {status}
    </div>
{/if}

<div class="space-y-6">
    <Form action={requestUrl} method="post">
        {#snippet children({ errors, processing })}
            <div class="grid gap-2">
                <Label for="email">Adresse e-mail</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    placeholder="prenom.nom@exemple.fr"
                    required
                />
                <InputError message={errors.email} />
            </div>

            <div class="my-6 flex items-center justify-start">
                <Button
                    type="submit"
                    class="w-full"
                    disabled={processing}
                    data-test="email-password-reset-link-button"
                >
                    {#if processing}<Spinner />{/if}
                    Envoyer le lien de réinitialisation
                </Button>
            </div>
        {/snippet}
    </Form>

    <div class="space-x-1 text-center text-sm text-muted-foreground">
        <span>Vous vous souvenez de votre mot de passe ?</span>
        <TextLink href="/connexion">Se connecter</TextLink>
    </div>
</div>
