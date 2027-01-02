<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Notions', href: '/notions' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { ChevronDown, ChevronRight, Pencil, Plus, Search, Upload } from '@lucide/svelte';
    import NotionController from '@/actions/App/Http/Controllers/NotionController';
    import AppHead from '@/components/AppHead.svelte';
    import DeleteNotion from '@/components/DeleteNotion.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
    import { Checkbox } from '@/components/ui/checkbox';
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
        matiere?: string | { nom?: string | null } | null;
        parcours?: string | { nom?: string | null } | Array<string | { nom?: string | null }> | null;
    }

    let { notions = [] }: { notions?: Notion[] } = $props();

    let searchTerm = $state('');
    let selectedSubject = $state('Toutes les matières');
    let selectedPath = $state('Tous les parcours');
    let sortBy = $state('matiere');
    let visibleLimit = $state(6);
    let selectedIds = $state<string[]>([]);
    let collapsedGroups = $state<string[]>([]);

    const subjectName = (notion: Notion) => {
        if (typeof notion.matiere === 'string') return notion.matiere;
        return notion.matiere?.nom || 'Matière non renseignée';
    };

    const pathNames = (notion: Notion) => {
        const parcours = notion.parcours;
        if (!parcours) return [];
        const values = Array.isArray(parcours) ? parcours : [parcours];
        return values.map((path) =>
            typeof path === 'string' ? path : path.nom || '',
        ).filter(Boolean);
    };

    const subjects = $derived(
        [...new Set(notions.map(subjectName))].sort((a, b) => a.localeCompare(b, 'fr')),
    );
    const paths = $derived(
        [...new Set(notions.flatMap(pathNames))].sort((a, b) => a.localeCompare(b, 'fr')),
    );
    const filteredNotions = $derived.by(() => {
        const query = searchTerm.trim().toLocaleLowerCase('fr');
        return notions
            .filter((notion) => {
                const matchesQuery =
                    !query ||
                    notion.nom.toLocaleLowerCase('fr').includes(query) ||
                    (notion.description || '').toLocaleLowerCase('fr').includes(query);
                const matchesSubject =
                    selectedSubject === 'Toutes les matières' ||
                    subjectName(notion) === selectedSubject;
                const matchesPath =
                    selectedPath === 'Tous les parcours' ||
                    pathNames(notion).includes(selectedPath);
                return matchesQuery && matchesSubject && matchesPath;
            })
            .sort((a, b) => {
                if (sortBy === 'nom') return a.nom.localeCompare(b.nom, 'fr');
                if (sortBy === 'coefficient') {
                    return (b.coef_progression || 0) - (a.coef_progression || 0);
                }
                return (
                    subjectName(a).localeCompare(subjectName(b), 'fr') ||
                    a.nom.localeCompare(b.nom, 'fr')
                );
            });
    });
    const visibleNotions = $derived(filteredNotions.slice(0, visibleLimit));
    const groupedNotions = $derived.by(() => {
        const groups = new Map<string, Notion[]>();
        for (const notion of visibleNotions) {
            const subject = subjectName(notion);
            groups.set(subject, [...(groups.get(subject) || []), notion]);
        }
        return [...groups.entries()].map(([subject, items]) => ({ subject, items }));
    });
    const allVisibleSelected = $derived(
        visibleNotions.length > 0 &&
            visibleNotions.every((notion) => selectedIds.includes(String(notion.id_notion))),
    );

    function toggleVisibleSelection() {
        const visibleIds = visibleNotions.map((notion) => String(notion.id_notion));
        selectedIds = allVisibleSelected
            ? selectedIds.filter((id) => !visibleIds.includes(id))
            : [...new Set([...selectedIds, ...visibleIds])];
    }

    function toggleSelection(id: string) {
        selectedIds = selectedIds.includes(id)
            ? selectedIds.filter((selectedId) => selectedId !== id)
            : [...selectedIds, id];
    }

    function toggleGroup(subject: string) {
        collapsedGroups = collapsedGroups.includes(subject)
            ? collapsedGroups.filter((group) => group !== subject)
            : [...collapsedGroups, subject];
    }
</script>

<AppHead title="Notions" />

<main class="min-h-full bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-5">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Notions</h1>
                <p class="mt-1 max-w-2xl text-sm text-slate-600">
                    Retrouvez et organisez les notions de votre programme pédagogique.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button
                    variant="outline"
                    disabled
                    title="L'import d'une liste n'est pas encore disponible"
                    class="h-10 cursor-not-allowed border-indigo-700 text-indigo-700 opacity-70"
                >
                    <Upload size={16} aria-hidden="true" />
                    Importer une liste
                </Button>
                <Button
                    asChild
                    class="h-10 bg-indigo-800 px-4 text-white hover:bg-indigo-900"
                >
                    {#snippet children(props)}
                        <Link {...props} href={NotionController.create.url()} class={props.class}>
                            <Plus size={16} aria-hidden="true" />
                            Ajouter une notion
                        </Link>
                    {/snippet}
                </Button>
            </div>
        </header>

        <Card class="gap-0 rounded-lg border-slate-200 py-0 shadow-sm">
            <CardHeader class="block px-4 pt-4 pb-3">
                <CardTitle class="text-sm font-semibold text-slate-800">
                    Rechercher et filtrer
                </CardTitle>
            </CardHeader>
            <CardContent class="grid gap-3 px-4 pb-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="grid gap-1.5">
                    <Label for="search-term" class="text-xs font-semibold text-slate-700">
                        Nom de la notion
                    </Label>
                    <span class="relative">
                        <Search size={16} class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true" />
                        <Input
                            id="search-term"
                            bind:value={searchTerm}
                            type="search"
                            placeholder="Ex. : fractions"
                            class="h-9 w-full pl-9"
                        />
                    </span>
                </div>
                <div class="grid gap-1.5">
                    <Label for="subject-filter" class="text-xs font-semibold text-slate-700">Matière</Label>
                    <Select
                        bind:value={selectedSubject}
                    >
                        <SelectTrigger id="subject-filter" class="w-full">{selectedSubject}</SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Toutes les matières">Toutes les matières</SelectItem>
                        {#each subjects as subject (subject)}
                                <SelectItem value={subject}>{subject}</SelectItem>
                        {/each}
                        </SelectContent>
                    </Select>
                </div>
                <div class="grid gap-1.5">
                    <Label for="path-filter" class="text-xs font-semibold text-slate-700">Parcours</Label>
                    <Select
                        bind:value={selectedPath}
                    >
                        <SelectTrigger id="path-filter" class="w-full">{selectedPath}</SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Tous les parcours">Tous les parcours</SelectItem>
                        {#each paths as path (path)}
                                <SelectItem value={path}>{path}</SelectItem>
                        {/each}
                        </SelectContent>
                    </Select>
                </div>
                <div class="grid gap-1.5">
                    <Label for="sort-filter" class="text-xs font-semibold text-slate-700">Trier par</Label>
                    <Select
                        bind:value={sortBy}
                    >
                        <SelectTrigger id="sort-filter" class="w-full">
                            {sortBy === 'matiere'
                                ? 'Matière, puis nom'
                                : sortBy === 'nom'
                                  ? 'Nom'
                                  : 'Coefficient décroissant'}
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="matiere">Matière, puis nom</SelectItem>
                            <SelectItem value="nom">Nom</SelectItem>
                            <SelectItem value="coefficient">Coefficient décroissant</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </CardContent>
        </Card>

        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-700">
            <p class="font-semibold">
                {filteredNotions.length.toLocaleString('fr-FR')} résultat{filteredNotions.length > 1 ? 's' : ''}
                · regroupés par matière
            </p>
            <div class="inline-flex items-center gap-2 font-medium">
                <Checkbox
                    checked={allVisibleSelected}
                    onclick={toggleVisibleSelection}
                    aria-label="Sélectionner les notions affichées"
                />
                <span>Sélectionner les notions affichées</span>
            </div>
        </div>

        <Card class="gap-0 overflow-hidden rounded-lg border-slate-200 py-0 shadow-sm">
            <CardContent class="p-0">
            {#if filteredNotions.length === 0}
                <div class="px-6 py-12 text-center">
                    <h2 class="text-base font-semibold text-slate-900">Aucune notion trouvée</h2>
                    <p class="mt-1 text-sm text-slate-600">Modifiez vos filtres ou ajoutez une notion.</p>
                    <Button asChild class="mt-4 bg-indigo-800 text-white hover:bg-indigo-900">
                        {#snippet children(props)}
                            <Link {...props} href={NotionController.create.url()} class={props.class}>
                                <Plus size={16} aria-hidden="true" />
                                Ajouter une notion
                            </Link>
                        {/snippet}
                    </Button>
                </div>
            {:else}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                        <thead class="bg-white text-xs font-semibold text-slate-600">
                            <tr>
                                <th scope="col" class="w-10 px-3 py-3"></th>
                                <th scope="col" class="px-3 py-3">Notion</th>
                                <th scope="col" class="w-40 px-3 py-3">Coefficient par défaut</th>
                                <th scope="col" class="px-3 py-3">Utilisée dans (parcours)</th>
                                <th scope="col" class="w-24 px-3 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            {#each groupedNotions as group (group.subject)}
                                <tr class="bg-slate-100/80">
                                    <th colspan="5" class="px-3 py-2 text-left">
                                        <Button
                                        variant="ghost"
                                        size="sm"
                                            class="inline-flex items-center gap-2 font-semibold text-slate-800 hover:text-indigo-800"
                                            aria-expanded={!collapsedGroups.includes(group.subject)}
                                            onclick={() => toggleGroup(group.subject)}
                                        >
                                            {#if collapsedGroups.includes(group.subject)}
                                                <ChevronRight size={16} aria-hidden="true" />
                                            {:else}
                                                <ChevronDown size={16} aria-hidden="true" />
                                            {/if}
                                            {group.subject}
                                            <span class="text-xs font-normal text-slate-500">
                                                · {filteredNotions.filter((notion) => subjectName(notion) === group.subject).length}
                                                notions
                                            </span>
                                        </Button>
                                    </th>
                                </tr>
                                {#if !collapsedGroups.includes(group.subject)}
                                    {#each group.items as notion (notion.id_notion)}
                                        <tr class="border-t border-slate-200 hover:bg-slate-50">
                                            <td class="px-3 py-3">
                                                <Checkbox
                                                    checked={selectedIds.includes(String(notion.id_notion))}
                                                    onclick={() => toggleSelection(String(notion.id_notion))}
                                                    aria-label={`Sélectionner ${notion.nom}`}
                                                />
                                            </td>
                                            <td class="px-3 py-3">
                                                <Link href={NotionController.show.url(notion.id_notion)} class="font-semibold text-slate-900 hover:text-indigo-700">
                                                    {notion.nom}
                                                </Link>
                                                {#if notion.description}
                                                    <p class="mt-0.5 text-xs text-slate-500">{notion.description}</p>
                                                {/if}
                                            </td>
                                            <td class="px-3 py-3 text-slate-700">
                                                {notion.coef_progression != null ? `Coefficient ${notion.coef_progression}` : '—'}
                                            </td>
                                            <td class="px-3 py-3">
                                                {#if pathNames(notion).length}
                                                    <div class="flex flex-wrap gap-1.5">
                                                        {#each pathNames(notion) as path (path)}
                                                            <Badge variant="outline">{path}</Badge>
                                                        {/each}
                                                    </div>
                                                {:else}
                                                    <span class="text-xs text-slate-500">Aucun parcours</span>
                                                {/if}
                                            </td>
                                            <td class="px-3 py-3 text-right">
                                                <div class="flex justify-end gap-2">
                                                <Button
                                                    asChild
                                                    variant="outline"
                                                    size="icon"
                                                    aria-label={`Modifier ${notion.nom}`}
                                                    class="size-8 border-slate-300 p-0 text-slate-700 hover:border-indigo-600 hover:text-indigo-700"
                                                >
                                                    {#snippet children(props)}
                                                        <Link {...props} href={NotionController.edit.url(notion.id_notion)} class={props.class}>
                                                            <Pencil size={16} aria-hidden="true" />
                                                        </Link>
                                                    {/snippet}
                                                </Button>
                                                <DeleteNotion id={notion.id_notion} nom={notion.nom} compact />
                                                </div>
                                            </td>
                                        </tr>
                                    {/each}
                                {/if}
                            {/each}
                        </tbody>
                    </table>
                </div>
                <footer class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-xs text-slate-600">
                    <span>{visibleNotions.length} notion{visibleNotions.length > 1 ? 's' : ''} affichée{visibleNotions.length > 1 ? 's' : ''} sur {filteredNotions.length}</span>
                    {#if visibleNotions.length < filteredNotions.length}
                        <Button
                            variant="outline"
                            onclick={() => (visibleLimit += 50)}
                            class="border-indigo-700 text-indigo-700 hover:bg-indigo-50"
                        >
                            Afficher 50 notions de plus
                        </Button>
                    {/if}
                </footer>
            {/if}
            </CardContent>
        </Card>
    </div>
</main>