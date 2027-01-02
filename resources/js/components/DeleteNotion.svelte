<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import { Trash2 } from '@lucide/svelte';
    import NotionController from '@/actions/App/Http/Controllers/NotionController';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
    } from '@/components/ui/dialog';

    let {
        id,
        nom,
        compact = false,
    }: { id: number | string; nom: string; compact?: boolean } = $props();

    let open = $state(false);
</script>

<Button
    variant="outline"
    size={compact ? 'icon' : 'default'}
    aria-label={`Supprimer ${nom}`}
    class={compact
        ? 'size-8 border-slate-300 p-0 text-red-600 hover:border-red-600 hover:text-red-700'
        : 'border-red-300 text-red-600 hover:bg-red-50 hover:text-red-700'}
    onclick={() => (open = true)}
>
    <Trash2 size={16} aria-hidden="true" />
    {#if !compact}Supprimer{/if}
</Button>

<Dialog bind:open>
    <DialogContent class="text-left">
        <Form
            {...NotionController.destroy.form(Number(id))}
            class="space-y-6"
            options={{ preserveScroll: true }}
            onSuccess={() => (open = false)}
        >
            {#snippet children({ processing })}
                <div class="space-y-3">
                    <DialogTitle>Supprimer « {nom} » ?</DialogTitle>
                    <DialogDescription>
                        Cette action est définitive.
                    </DialogDescription>
                </div>
                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        onclick={() => (open = false)}>Annuler</Button
                    >
                    <Button
                        type="submit"
                        variant="destructive"
                        disabled={processing}
                    >
                        {processing ? 'Suppression…' : 'Supprimer'}
                    </Button>
                </DialogFooter>
            {/snippet}
        </Form>
    </DialogContent>
</Dialog>
