<script lang="ts">
    import { Link, page, router } from '@inertiajs/svelte';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import LogOut from '@lucide/svelte/icons/log-out';
    import ProfesseurAvatar from '@/components/ProfesseurAvatar.svelte';
    import { identiteProfesseur } from '@/lib/professeur';
    import { toUrl } from '@/lib/utils';
    import { logout } from '@/routes';
    import { edit } from '@/routes/profile';

    const user = $derived(page.props.auth.user);
    const identite = $derived(identiteProfesseur(user));
    const fullName = $derived(identite.nomComplet);
    const photo = $derived(identite.photo);

    function handleLogout(propsOnClick?: () => void) {
        return () => {
            propsOnClick?.();
            router.flushAll();
        };
    }
</script>

{#if user}
    <div class="flex flex-col gap-2">
        <Link
            href={toUrl(edit())}
            class="flex min-h-11 items-center gap-3 rounded-md px-1 py-1 text-[#26332e] hover:bg-[#f2f8f4] group-data-[collapsible=icon]:size-11 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-0"
            aria-label={`Profil de ${fullName}`}
        >
            <ProfesseurAvatar nom={fullName} {photo} />
            <span
                class="grid min-w-0 flex-1 text-left leading-tight group-data-[collapsible=icon]:hidden"
            >
                <span class="truncate text-sm font-semibold">{fullName}</span>
                <span class="truncate text-xs text-[#5b6b63]">
                    Professeur
                </span>
            </span>
            <ChevronRight
                class="size-4 shrink-0 text-[#26332e] group-data-[collapsible=icon]:hidden"
                aria-hidden="true"
            />
        </Link>

        <Link
            href={logout()}
            as="button"
            onclick={handleLogout()}
            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md border border-[#16845f] px-3 text-sm font-semibold group-data-[collapsible=icon]:size-11 group-data-[collapsible=icon]:px-0 text-[#087653] transition-colors hover:bg-[#eaf6ef] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16845f]"
            data-test="logout-button"
        >
            <LogOut class="size-4 shrink-0" aria-hidden="true" />
            <span class="group-data-[collapsible=icon]:sr-only">Se déconnecter</span>
        </Link>
    </div>
{/if}
