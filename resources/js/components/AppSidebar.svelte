<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
    } from '@/components/ui/sidebar';
    import {
        sectionsPrincipales,
        sectionsSecondaires,
    } from '@/lib/navigation';
    import { toUrl } from '@/lib/utils';
    import { dashboard as accueil } from '@/routes/professeur';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const mainNavItems = [...sectionsPrincipales, ...sectionsSecondaires];
</script>

<Sidebar
    class="border-r border-sidebar-border [--sidebar-background:#ffffff] [--sidebar-foreground:#26332e] [--sidebar-accent:#e1f3e9] [--sidebar-accent-foreground:#087653] [--sidebar-border:#e5eee9] [--sidebar-ring:#10b981]"
    collapsible="icon"
    variant="sidebar"
>
    <SidebarHeader
        class="h-16 justify-center px-4 py-2 group-data-[collapsible=icon]:h-12 group-data-[collapsible=icon]:items-center group-data-[collapsible=icon]:px-2"
    >
        <Link
            href={toUrl(accueil())}
            class="flex min-h-11 items-center rounded-md group-data-[collapsible=icon]:[&_.logo-wordmark]:hidden"
            aria-label="LogiBloom, accueil"
        >
            <AppLogoIcon size="sidebar" />
        </Link>
    </SidebarHeader>

    <SidebarContent class="pt-0">
        <NavMain items={mainNavItems} />
    </SidebarContent>

    <SidebarFooter
        class="mx-3 gap-0 border-t border-sidebar-border px-0 py-3 group-data-[collapsible=icon]:mx-2.5"
    >
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}
