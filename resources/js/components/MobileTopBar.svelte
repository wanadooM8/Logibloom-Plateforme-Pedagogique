<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import ProfesseurAvatar from '@/components/ProfesseurAvatar.svelte';
    import { identiteProfesseur } from '@/lib/professeur';
    import { toUrl } from '@/lib/utils';
    import { dashboard as accueil } from '@/routes/professeur';
    import { edit } from '@/routes/profile';

    const user = $derived(page.props.auth.user);
    const identite = $derived(user ? identiteProfesseur(user) : null);
</script>

<header
    class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-[#e5eee9] bg-white px-4 md:hidden"
>
    <Link
        href={toUrl(accueil())}
        class="flex min-h-11 items-center"
        aria-label="LogiBloom, accueil"
    >
        <AppLogoIcon size="sidebar" />
    </Link>

    {#if identite}
        <Link
            href={toUrl(edit())}
            class="flex min-h-11 items-center gap-2 rounded-md px-1 text-sm font-semibold text-[#26332e] hover:bg-[#f2f8f4]"
            aria-label={`Mon compte, ${identite.nomComplet}`}
        >
            <ProfesseurAvatar nom={identite.nomComplet} photo={identite.photo} />
            <span class="max-w-[8rem] truncate">{identite.prenom}</span>
        </Link>
    {/if}
</header>
