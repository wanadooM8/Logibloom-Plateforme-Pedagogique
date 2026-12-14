<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import {
        SidebarGroup,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { toUrl } from '@/lib/utils';
    import type { NavItem } from '@/types';

    let {
        items = [],
    }: {
        items: NavItem[];
    } = $props();

    const url = currentUrlState();
</script>

<SidebarGroup class="px-3 py-0 group-data-[collapsible=icon]:px-2.5">
    <SidebarMenu>
        {#each items as item (toUrl(item.href))}
            {@const isActive = url.isCurrentUrl(item.href, url.currentUrl)}
            <SidebarMenuItem>
                <SidebarMenuButton
                    asChild
                    isActive={isActive}
                    tooltip={item.title}
                    class="h-11 gap-3 rounded-md px-3 text-sm font-medium text-[#26332e] group-data-[collapsible=icon]:size-11! group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-0! hover:bg-[#f2f8f4] hover:text-[#087653] data-[active=true]:bg-[#e1f3e9] data-[active=true]:font-semibold data-[active=true]:text-[#087653]"
                >
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={toUrl(item.href)}
                            class={props.class}
                            aria-current={isActive ? 'page' : undefined}
                        >
                            {#if item.icon}
                                <item.icon class="size-[1.125rem]! shrink-0" />
                            {/if}
                            <span class="group-data-[collapsible=icon]:sr-only"
                                >{item.title}</span
                            >
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        {/each}
    </SidebarMenu>
</SidebarGroup>
