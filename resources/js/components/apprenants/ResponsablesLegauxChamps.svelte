<script lang="ts">
    import Plus from '@lucide/svelte/icons/plus';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import {
        MAX_RESPONSABLES,
        nouveauResponsable,
        type SaisieResponsable,
    } from '@/lib/responsables';

    let {
        responsables = $bindable(),
        erreurs,
        onretrait,
    }: {
        responsables: SaisieResponsable[];
        /** Erreurs du formulaire, avec des clés comme « responsables.0.email ». */
        erreurs: Record<string, string | undefined>;
        /** Les positions changent après un retrait : le formulaire efface alors les erreurs. */
        onretrait?: () => void;
    } = $props();

    const champs = [
        { nom: 'prenom', libelle: 'Prénom', type: 'text', max: 50 },
        { nom: 'nom', libelle: 'Nom', type: 'text', max: 50 },
        { nom: 'email', libelle: 'Adresse e-mail', type: 'email', max: 50 },
        { nom: 'telephone', libelle: 'Téléphone', type: 'tel', max: 25 },
    ] as const;

    function ajouter() {
        responsables = [...responsables, nouveauResponsable()];
    }

    function retirer(position: number) {
        responsables = responsables.filter((_, index) => index !== position);
        onretrait?.();
    }
</script>

<div class="space-y-4">
    {#each responsables as responsable, position (responsable)}
        <fieldset class="rounded-lg border border-slate-200 p-4">
            <legend class="px-1 text-sm font-semibold">
                Responsable légal {position + 1}
            </legend>

            <div class="grid gap-4 sm:grid-cols-2">
                {#each champs as champ (champ.nom)}
                    {@const id = `responsable-${position}-${champ.nom}`}
                    {@const erreur =
                        erreurs[`responsables.${position}.${champ.nom}`]}
                    <div>
                        <label for={id} class="mb-2 block text-sm font-semibold">
                            {champ.libelle}
                        </label>
                        <input
                            {id}
                            type={champ.type}
                            maxlength={champ.max}
                            autocomplete="off"
                            class="w-full rounded-md border border-indigo-300 bg-white px-3.5 py-3 text-sm text-slate-900 focus:border-indigo-800 focus:ring-2 focus:ring-indigo-200 focus:outline-none"
                            aria-invalid={erreur ? 'true' : undefined}
                            aria-describedby={erreur ? `${id}-erreur` : undefined}
                            bind:value={responsable[champ.nom]}
                        />
                        {#if erreur}
                            <p id="{id}-erreur" class="mt-1 text-xs text-red-600">
                                {erreur}
                            </p>
                        {/if}
                    </div>
                {/each}
            </div>

            {#if erreurs[`responsables.${position}.id_parent`]}
                <p class="mt-2 text-xs text-red-600">
                    {erreurs[`responsables.${position}.id_parent`]}
                </p>
            {/if}

            <button
                type="button"
                class="mt-3 inline-flex items-center gap-2 rounded-md px-2 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"
                aria-label={`Retirer le responsable légal ${position + 1}`}
                onclick={() => retirer(position)}
            >
                <Trash2 class="size-4" />
                Retirer
            </button>
        </fieldset>
    {:else}
        <p class="text-sm text-slate-600">Aucun responsable légal renseigné.</p>
    {/each}

    {#if erreurs.responsables}
        <p class="text-xs text-red-600">{erreurs.responsables}</p>
    {/if}

    <button
        type="button"
        class="inline-flex items-center gap-2 rounded-md border-2 border-indigo-800 bg-white px-4 py-2 text-sm font-semibold text-indigo-900 hover:bg-indigo-50 disabled:cursor-not-allowed disabled:opacity-50"
        disabled={responsables.length >= MAX_RESPONSABLES}
        onclick={ajouter}
    >
        <Plus class="size-4" />
        {responsables.length ? 'Ajouter un autre responsable' : 'Ajouter un responsable'}
    </button>
</div>
