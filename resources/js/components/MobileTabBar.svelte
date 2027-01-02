<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Ellipsis from '@lucide/svelte/icons/ellipsis';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { sectionsPrincipales, sectionsSecondaires } from '@/lib/navigation';
    import { toUrl } from '@/lib/utils';
    import { plus } from '@/routes/professeur';
    import type { NavItem } from '@/types';

    const url = currentUrlState();

    // « Plus » reste actif sur sa page et sur les sections qu'il regroupe.
    const onglets: NavItem[] = [
        ...sectionsPrincipales,
        { title: 'Plus', href: plus(), icon: Ellipsis },
    ];

    function estActif(item: NavItem): boolean {
        if (item.title === 'Plus') {
            return [item, ...sectionsSecondaires].some((section) =>
                url.isCurrentOrParentUrl(section.href, url.currentUrl),
            );
        }

        return url.isCurrentOrParentUrl(item.href, url.currentUrl);
    }
</script>

<nav
    class="fixed inset-x-0 bottom-0 z-20 border-t border-[#e5eee9] bg-white pb-[env(safe-area-inset-bottom)] md:hidden"
    aria-label="Navigation principale"
>
    <ul class="grid grid-cols-4">
        {#each onglets as item (item.title)}
            {@const actif = estActif(item)}
            <li>
                <Link
                    href={toUrl(item.href)}
                    class="flex min-h-14 flex-col items-center justify-center gap-0.5 text-xs font-semibold {actif
                        ? 'text-[#087653]'
                        : 'text-[#26332e]'}"
                    aria-current={actif ? 'page' : undefined}
                >
                    {#if item.icon}
                        <item.icon class="size-5" />
                    {/if}
                    {item.title}
                </Link>
            </li>
        {/each}
    </ul>
</nav>
