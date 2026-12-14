<script lang="ts">
    import type { Snippet } from 'svelte';
    import AppContent from '@/components/AppContent.svelte';
    import AppShell from '@/components/AppShell.svelte';
    import AppSidebar from '@/components/AppSidebar.svelte';
    import AppSidebarHeader from '@/components/AppSidebarHeader.svelte';
    import MobileTabBar from '@/components/MobileTabBar.svelte';
    import MobileTopBar from '@/components/MobileTopBar.svelte';
    import { Toaster } from '@/components/ui/sonner';
    import type { BreadcrumbItem } from '@/types';

    let {
        breadcrumbs = [],
        children,
    }: {
        breadcrumbs?: BreadcrumbItem[];
        children?: Snippet;
    } = $props();
</script>

<AppShell variant="sidebar">
    <AppSidebar />
    <AppContent variant="sidebar" class="min-w-0 overflow-x-clip pb-16 md:pb-0">
        <MobileTopBar />
        <AppSidebarHeader {breadcrumbs} />
        {@render children?.()}
    </AppContent>
    <MobileTabBar />
    <Toaster />
</AppShell>
