<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Notions', href: '/notions' },
            { title: 'Détail de la notion', href: '/notions' },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { ArrowLeft, Pencil } from '@lucide/svelte';
    import NotionController from '@/actions/App/Http/Controllers/NotionController';
    import AppHead from '@/components/AppHead.svelte';
    import DeleteNotion from '@/components/DeleteNotion.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
    } from '@/components/ui/card';

    interface Notion {
        id_notion: number | string;
        nom: string;
        description?: string | null;
        coef_progression?: number | null;
        commentaire?: string | null;
        matiere_id: number | string;
        matiere?: string | { nom?: string | null } | null;
    }

    let { notions: notion }: { notions: Notion } = $props();
    const subjectName = $derived(
        typeof notion.matiere === 'string'
            ? notion.matiere
            : notion.matiere?.nom || null,
    );
</script>

<AppHead title={notion.nom} />

<main class="min-h-full bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-3xl space-y-6">
        <Link href={NotionController.index.url()} class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-indigo-700">
            <ArrowLeft size={16} aria-hidden="true" />
            Retour aux notions
        </Link>

        <Card class="gap-0 overflow-hidden rounded-lg border-slate-200 py-0 shadow-sm">
            <CardHeader class="flex flex-col justify-between gap-4 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-start sm:px-7 sm:py-7">
                <div>
                    <CardDescription class="font-semibold text-indigo-700">
                        Notion pédagogique
                    </CardDescription>
                    <h1 class="mt-1 text-2xl font-semibold leading-none tracking-tight text-slate-900">
                        {notion.nom}
                    </h1>
                    {#if subjectName}
                        <Badge variant="outline" class="mt-3">{subjectName}</Badge>
                    {/if}
                </div>
                <div class="flex shrink-0 gap-2">
                <Button asChild class="shrink-0 bg-indigo-800 text-white hover:bg-indigo-900">
                    {#snippet children(props)}
                        <Link {...props} href={NotionController.edit.url(notion.id_notion)} class={props.class}>
                            <Pencil size={16} aria-hidden="true" />
                            Modifier
                        </Link>
                    {/snippet}
                </Button>
                <DeleteNotion id={notion.id_notion} nom={notion.nom} />
                </div>
            </CardHeader>

            <CardContent class="p-0">
                <dl class="grid gap-6 p-5 sm:grid-cols-2 sm:p-7">
                <div class="rounded-md bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Coefficient par défaut</dt>
                    <dd class="mt-2 text-base font-semibold text-slate-900">
                        {notion.coef_progression != null ? `Coefficient ${notion.coef_progression}` : 'Non renseigné'}
                    </dd>
                </div>
                <div class="rounded-md bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Matière</dt>
                    <dd class="mt-2 text-base font-semibold text-slate-900">{subjectName || 'Non renseignée'}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-semibold text-slate-800">Description</dt>
                    <dd class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">
                        {notion.description || 'Aucune description renseignée.'}
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-semibold text-slate-800">Commentaire</dt>
                    <dd class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">
                        {notion.commentaire || 'Aucun commentaire.'}
                    </dd>
                </div>
                </dl>
            </CardContent>
        </Card>
    </div>
</main>