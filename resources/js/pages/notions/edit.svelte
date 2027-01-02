<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Notions', href: '/notions' },
            { title: 'Modifier une notion', href: '/notions' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import { ArrowLeft, Check } from '@lucide/svelte';
    import NotionController from '@/actions/App/Http/Controllers/NotionController';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardFooter,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import {
        Select,
        SelectContent,
        SelectItem,
        SelectTrigger,
    } from '@/components/ui/select';

    interface Notion {
        id_notion: number | string;
        nom: string;
        description?: string | null;
        coef_progression?: number | null;
        commentaire?: string | null;
        matiere_id: number | string;
    }

    interface Matiere {
        id_matiere: number;
        nom: string;
    }

    let {
        notions: notion,
        matieres = [],
    }: { notions: Notion; matieres?: Matiere[] } = $props();
    let matiereId = $state('');

    $effect(() => {
        matiereId = String(notion.matiere_id);
    });
</script>

<AppHead title={`Modifier ${notion.nom}`} />

<main class="min-h-full bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-3xl space-y-6">
        <Link href={NotionController.index.url()} class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-indigo-700">
            <ArrowLeft size={16} aria-hidden="true" />
            Retour aux notions
        </Link>

        <header>
            <p class="text-sm font-semibold text-indigo-700">Modifier une notion</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{notion.nom}</h1>
            <p class="mt-1 text-sm text-slate-600">Mettez à jour les informations de cette notion.</p>
        </header>

        <Card class="gap-0 rounded-lg border-slate-200 py-0 shadow-sm">
            <Form {...NotionController.update.form(Number(notion.id_notion))}>
                {#snippet children({ errors, processing })}
                    <CardHeader class="block px-5 pt-5 pb-0 sm:px-7 sm:pt-7">
                        <CardTitle class="text-lg">Informations de la notion</CardTitle>
                        <CardDescription class="mt-1">
                            Les champs marqués d’un astérisque sont obligatoires.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6 px-5 py-5 sm:px-7 sm:py-7">
                        <div class="grid gap-2">
                            <Label for="nom">Nom de la notion <span class="text-red-600">*</span></Label>
                            <Input
                                id="nom"
                                name="nom"
                                value={notion.nom}
                                required
                                maxlength={255}
                                autocomplete="off"
                            />
                            <InputError message={errors.nom} />
                        </div>

                        <div class="grid gap-2">
                            <Label for="matiere_id">Matière <span class="text-red-600">*</span></Label>
                            <Select bind:value={matiereId} name="matiere_id">
                                <SelectTrigger id="matiere_id" class="w-full">
                                    {matieres.find((matiere) => String(matiere.id_matiere) === matiereId)?.nom || 'Sélectionner une matière'}
                                </SelectTrigger>
                                <SelectContent>
                                    {#each matieres as matiere (matiere.id_matiere)}
                                        <SelectItem value={String(matiere.id_matiere)}>
                                            {matiere.nom}
                                        </SelectItem>
                                    {/each}
                                </SelectContent>
                            </Select>
                            <InputError message={errors.matiere_id} />
                        </div>

                        <div class="grid gap-2">
                            <Label for="description">Description</Label>
                            <textarea
                                id="description"
                                name="description"
                                maxlength="255"
                                rows="3"
                                placeholder="Décrivez brièvement cette notion"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                            >{notion.description || ''}</textarea>
                            <InputError message={errors.description} />
                        </div>

                        <div class="grid gap-2 sm:max-w-xs">
                            <Label for="coef_progression">Coefficient par défaut <span class="text-red-600">*</span></Label>
                            <Input
                                id="coef_progression"
                                name="coef_progression"
                                type="number"
                                min="1"
                                max="100"
                                step="1"
                                value={notion.coef_progression ?? 1}
                                required
                            />
                            <p class="text-xs text-slate-500">Choisissez une valeur comprise entre 1 et 100.</p>
                            <InputError message={errors.coef_progression} />
                        </div>

                        <div class="grid gap-2">
                            <Label for="commentaire">Commentaire</Label>
                            <textarea
                                id="commentaire"
                                name="commentaire"
                                maxlength="255"
                                rows="3"
                                placeholder="Une précision à destination de l'équipe pédagogique"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                            >{notion.commentaire || ''}</textarea>
                            <InputError message={errors.commentaire} />
                        </div>

                    </CardContent>
                    <CardFooter class="w-full flex-col-reverse justify-end gap-3 border-t border-slate-200 px-5 pt-4 sm:flex-row sm:px-7">
                        <Button asChild variant="outline">
                            {#snippet children(props)}
                                <Link {...props} href={NotionController.show.url(notion.id_notion)} class={props.class}>
                                    Annuler
                                </Link>
                            {/snippet}
                        </Button>
                        <Button type="submit" disabled={processing} class="bg-indigo-800 text-white hover:bg-indigo-900">
                            <Check size={16} aria-hidden="true" />
                            {processing ? 'Enregistrement…' : 'Enregistrer les modifications'}
                        </Button>
                    </CardFooter>
                {/snippet}
            </Form>
        </Card>
    </div>
</main>