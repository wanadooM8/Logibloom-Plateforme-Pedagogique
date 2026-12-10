<script lang="ts">
    import { Link, router } from "@inertiajs/svelte";
    import AppHead from "@/components/AppHead.svelte";
    import Eye from "@lucide/svelte/icons/eye";
    import EyeOff from "@lucide/svelte/icons/eye-off";
    import AppLogo from "@/components/AppLogo.svelte";
    import { home } from "@/routes";

    let showPassword = $state(false);
    let showConfirmPassword = $state(false);
    let form = $state({
        prenom: "",
        nom: "",
        email: "",
        password: "",
        password_confirmation: "",
    });

    let errors = $state<Record<string, string>>({});
    let processing = $state(false);

    function submit(event: SubmitEvent) {
        event.preventDefault();

        router.post("/register", form, {
            onStart: () => {
                processing = true;
                errors = {};
            },
            onError: (serverErrors) => {
                errors = serverErrors as Record<string, string>;
                form.password = "";
                form.password_confirmation = "";
            },
            onFinish: () => {
                processing = false;
            },
        });
    }
</script>

<AppHead title="Créer mon compte" />

<div
    class="flex min-h-screen w-full items-center justify-center bg-[#063b29] px-4 py-12 antialiased"
>
    <div
        class="w-full max-w-[480px] flex flex-col gap-6 rounded-2xl bg-[#f4f6fb] p-6 sm:p-8 shadow-xl"
    >
        <!-- Logo et nom de l'application -->
        <div class="flex w-full items-center justify-center gap-3">
            <Link
                href={home()}
                class="register-logo"
                aria-label="LogiBloom, accueil"
            >
                <AppLogo />
            </Link>
        </div>

        <!-- Titre et description -->
        <div class="flex flex-col gap-1.5">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Créer mon compte
            </h1>
            <p class="text-sm text-slate-500 leading-snug">
                Renseignez vos informations. Un e-mail de confirmation vous sera
                envoyé pour activer le compte.
            </p>
            <p class="pt-2 text-xs text-slate-400">
                Tous les champs sont obligatoires.
            </p>
        </div>

        <!-- Formulaire d'inscription -->
        <form onsubmit={submit} class="flex flex-col gap-5">
            <!-- Page non connecté au backend donc évite d'afficher une erreur lors de la soumission -->
            <div class="flex flex-col gap-3.5">
                <h2 class="text-sm font-bold text-slate-900">
                    Vos informations
                </h2>

                <div class="flex flex-col gap-1.5">
                    <label
                        for="firstname"
                        class="text-sm font-bold text-slate-900"
                    >
                        Prénom
                    </label>
                    <input
                        id="prenom"
                        name="prenom"
                        bind:value={form.prenom}
                        type="text"
                        required
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 shadow-xs transition-colors placeholder:text-slate-400 focus:border-[#353299] focus:outline-none focus:ring-1 focus:ring-[#353299]"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label
                        for="lastname"
                        class="text-sm font-bold text-slate-900"
                    >
                        Nom
                    </label>
                    <input
                        id="nom"
                        name="nom"
                        bind:value={form.nom}
                        type="text"
                        required
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 shadow-xs transition-colors placeholder:text-slate-400 focus:border-[#353299] focus:outline-none focus:ring-1 focus:ring-[#353299]"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-bold text-slate-900">
                        Adresse e-mail
                    </label>
                    <p class="text-xs text-slate-500">
                        Vous recevrez le lien d'activation à cette adresse.
                        Exemple : prenom.nom@exemple.fr
                    </p>
                    <input
                        id="email"
                        name="email"
                        bind:value={form.email}
                        type="email"
                        required
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 shadow-xs transition-colors placeholder:text-slate-400 focus:border-[#353299] focus:outline-none focus:ring-1 focus:ring-[#353299]"
                    />
                </div>
            </div>

            <style>
                .register-logo {
                    display: inline-flex;
                    color: inherit;
                    text-decoration: none;
                }

                .register-logo :global(.logo) {
                    gap: 0.75rem;
                    color: #222956;
                    --lb-brand: #222956;
                }

                .register-logo :global(.logo-emblem) {
                    width: 2.75rem;
                    height: auto;
                }
                .register-logo :global(.logo-gears) {
                    width: 2.125rem;
                    height: auto;
                }
                .register-logo :global(.logo-wordmark) {
                    font-size: 1.5rem;
                }
            </style>

            <div class="flex flex-col gap-3.5 pt-1">
                <h2 class="text-sm font-bold text-slate-900">
                    Votre mot de passe
                </h2>

                <div class="flex flex-col gap-1.5">
                    <label
                        for="password"
                        class="text-sm font-bold text-slate-900"
                    >
                        Mot de passe
                    </label>
                    <p class="text-xs text-slate-500">
                        12 caractères minimum, avec des lettres et des chiffres.
                    </p>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type={showPassword ? "text" : "password"}
                            bind:value={form.password}
                            required
                            class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-24 text-sm text-slate-900 shadow-xs transition-colors placeholder:text-slate-400 focus:border-[#353299] focus:outline-none focus:ring-1 focus:ring-[#353299]"
                        />
                        <button
                            type="button"
                            onclick={() => (showPassword = !showPassword)}
                            class="absolute inset-y-0 right-0 flex items-center gap-1.5 pr-3 text-xs font-semibold text-[#3b38a6] hover:text-[#2d2a84] focus:outline-none cursor-pointer"
                            tabindex="-1"
                        >
                            {#if showPassword}
                                <EyeOff class="size-4" />
                                <span>Masquer</span>
                            {:else}
                                <Eye class="size-4" />
                                <span>Afficher</span>
                            {/if}
                        </button>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label
                        for="password_confirmation"
                        class="text-sm font-bold text-slate-900"
                    >
                        Confirmer le mot de passe
                    </label>
                    <p class="text-xs text-slate-500">
                        Saisissez à nouveau le même mot de passe.
                    </p>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type={showConfirmPassword ? "text" : "password"}
                            bind:value={form.password_confirmation}
                            required
                            class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-24 text-sm text-slate-900 shadow-xs transition-colors placeholder:text-slate-400 focus:border-[#353299] focus:outline-none focus:ring-1 focus:ring-[#353299]"
                        />
                        <button
                            type="button"
                            onclick={() =>
                                (showConfirmPassword = !showConfirmPassword)}
                            class="absolute inset-y-0 right-0 flex items-center gap-1.5 pr-3 text-xs font-semibold text-[#3b38a6] hover:text-[#2d2a84] focus:outline-none cursor-pointer"
                            tabindex="-1"
                        >
                            {#if showConfirmPassword}
                                <EyeOff class="size-4" />
                                <span>Masquer</span>
                            {:else}
                                <Eye class="size-4" />
                                <span>Afficher</span>
                            {/if}
                        </button>
                    </div>
                </div>
            </div>

            <button
                type="submit"
                class="mt-2 flex h-11 w-full cursor-pointer items-center justify-center rounded-lg bg-[#353299] px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-[#2c2980] focus:outline-none focus:ring-2 focus:ring-[#353299] focus:ring-offset-2 active:bg-[#242169]"
            >
                Créer mon compte
            </button>
        </form>
    </div>
</div>
