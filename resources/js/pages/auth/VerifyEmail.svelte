<script module lang="ts">
    export const layout = {
        title: 'Vérifier votre adresse e-mail',
        description:
            'Cliquez sur le lien que nous venons de vous envoyer pour vérifier votre adresse e-mail.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { logout } from '@/routes';
    import { send } from '@/routes/verification';

    let {
        status = '',
    }: {
        status?: string;
    } = $props();
</script>

<AppHead title="Vérification de l’adresse e-mail" />

{#if status === 'verification-link-sent'}
    <div class="mb-4 text-center text-sm font-medium text-green-600">
        Un nouveau lien de vérification vient d’être envoyé à l’adresse e-mail
        utilisée lors de votre inscription.
    </div>
{/if}

<Form {...send.form()} class="space-y-6 text-center">
    {#snippet children({ processing })}
        <Button type="submit" disabled={processing} variant="secondary">
            {#if processing}<Spinner />{/if}
            Renvoyer l’e-mail de vérification
        </Button>

        <TextLink href={logout()} as="button" class="mx-auto block text-sm">
            Se déconnecter
        </TextLink>
    {/snippet}
</Form>
